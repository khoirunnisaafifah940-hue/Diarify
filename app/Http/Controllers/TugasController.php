<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\SubTugas;
use App\Models\Tugas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $filter = $request->query('status', 'semua');
        $sumber = $request->query('sumber', 'semua');

        $query = Tugas::with(['kategori', 'subTugas', 'tugasSekolah.guru'])
            ->where('user_id', $userId)
            ->orderByRaw("CASE WHEN status = 'belum' THEN 0 ELSE 1 END ASC")
            ->orderBy('deadline', 'asc');

        if ($filter === 'belum') {
            $query->where('status', 'belum');
        } elseif ($filter === 'selesai') {
            $query->where('status', 'selesai');
        }

        if ($sumber === 'guru') {
            $query->where('sumber_tugas', 'guru');
        } elseif ($sumber === 'pribadi') {
            $query->where('sumber_tugas', 'pribadi');
        }

        $tugasList = $query->get();

        $allTasks = Tugas::where('user_id', $userId)->get();
        $totalTugas = $allTasks->count();
        $tugasSelesai = $allTasks->where('status', 'selesai')->count();
        $tugasAktif = $totalTugas - $tugasSelesai;
        $totalDariGuru = $allTasks->where('sumber_tugas', 'guru')->count();
        $totalPribadi = $allTasks->where('sumber_tugas', 'pribadi')->count();

        $kategoris = Kategori::where('user_id', $userId)->get();

        return view('user.tugas.index', compact(
            'tugasList',
            'filter',
            'sumber',
            'totalTugas',
            'tugasSelesai',
            'tugasAktif',
            'totalDariGuru',
            'totalPribadi',
            'kategoris'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_tugas' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'date'],
            'sub_tugas' => ['nullable', 'array'],
            'sub_tugas.*' => ['nullable', 'string', 'max:255'],
        ]);

        // Ensure chosen category belongs to logged-in student
        Kategori::where('user_id', Auth::id())->findOrFail($validated['kategori_id']);

        DB::transaction(function () use ($validated) {
            $tugas = Tugas::create([
                'user_id' => Auth::id(),
                'kategori_id' => $validated['kategori_id'],
                'sumber_tugas' => 'pribadi',
                'mata_pelajaran' => $validated['mata_pelajaran'] ?? null,
                'judul_tugas' => $validated['judul_tugas'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'deadline' => $validated['deadline'],
                'status' => 'belum',
            ]);

            if (! empty($validated['sub_tugas'])) {
                foreach ($validated['sub_tugas'] as $sub) {
                    if (trim((string) $sub) !== '') {
                        SubTugas::create([
                            'tugas_id' => $tugas->id,
                            'judul_sub' => trim($sub),
                            'is_done' => false,
                        ]);
                    }
                }
            }

            if (DB::getDriverName() !== 'mysql') {
                Notifikasi::create([
                    'user_id' => Auth::id(),
                    'tugas_id' => $tugas->id,
                    'judul_notif' => 'Tugas Baru: ' . $tugas->judul_tugas,
                    'pesan' => 'Jangan lupa kerjakan sebelum ' . $tugas->deadline->format('d M Y H:i'),
                    'is_read' => false,
                ]);
            }
        });

        return redirect()->route('user.tugas.index')->with('success', 'Tugas tambahan pribadi & notifikasi pengingat berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::where('user_id', Auth::id())->findOrFail($id);

        if ($tugas->sumber_tugas === 'guru') {
            $validated = $request->validate([
                'catatan_siswa' => ['nullable', 'string', 'max:1000'],
            ]);
            $tugas->update(['catatan_siswa' => $validated['catatan_siswa'] ?? null]);

            return back()->with('success', 'Catatan pengerjaan tugas sekolah diperbarui.');
        }

        $validated = $request->validate([
            'judul_tugas' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        Kategori::where('user_id', Auth::id())->findOrFail($validated['kategori_id']);

        $tugas->update($validated);

        return redirect()->route('user.tugas.index')->with('success', 'Tugas tambahan berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $tugas = Tugas::where('user_id', Auth::id())->findOrFail($id);
        $nextStatus = $tugas->status === 'selesai' ? 'belum' : 'selesai';
        $tugas->status = $nextStatus;
        $tugas->completed_at = $nextStatus === 'selesai' ? now() : null;
        $tugas->save();

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function toggleSubTugas($id)
    {
        $sub = SubTugas::whereHas('tugas', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $sub->is_done = ! $sub->is_done;
        $sub->save();

        return back()->with('success', 'Checklist sub-tugas diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::where('user_id', Auth::id())->findOrFail($id);

        if ($tugas->sumber_tugas === 'guru') {
            abort(403, 'Tugas sekolah dari guru tidak dapat dihapus oleh siswa.');
        }

        $tugas->delete();

        return back()->with('success', 'Tugas tambahan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $tugasList = Tugas::with(['kategori', 'subTugas', 'tugasSekolah.guru'])
            ->where('user_id', Auth::id())
            ->orderBy('deadline', 'asc')
            ->get();

        $pdf = Pdf::loadView('exports.tugas_pdf', [
            'tugasList' => $tugasList,
            'user' => Auth::user(),
        ]);

        return $pdf->download('Laporan-Tugas-Diarify.pdf');
    }
}
