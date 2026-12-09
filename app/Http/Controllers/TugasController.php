<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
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
        $filter = $request->query('status', 'semua');  //memfilter status

        $query = Tugas::with(['kategori', 'subTugas']) // daftar tugas
            ->where('user_id', $userId)
            ->orderBy('deadline', 'asc');

        if ($filter === 'belum') {
            $query->where('status', 'belum');
        } elseif ($filter === 'selesai') {
            $query->where('status', 'selesai');
        }

        $tugasList = $query->get();
        $totalTugas = Tugas::where('user_id', $userId)->count();
        $tugasSelesai = Tugas::where('user_id', $userId)->where('status', 'selesai')->count();
        $tugasAktif = $totalTugas - $tugasSelesai; //selisih antara tugas selesai dan total tugas
        $kategoris = Kategori::where('user_id', $userId)->get();

        return view('user.tugas.index', compact(
            'tugasList',
            'filter',
            'totalTugas',
            'tugasSelesai',
            'tugasAktif',
            'kategoris'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_tugas' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['required', 'date'],
            'sub_tugas' => ['nullable', 'array'],
            'sub_tugas.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $tugas = Tugas::create([
                'user_id' => Auth::id(),
                'kategori_id' => $validated['kategori_id'],
                'judul_tugas' => $validated['judul_tugas'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'deadline' => $validated['deadline'],
                'status' => 'belum',
            ]);

            if (!empty($validated['sub_tugas'])) {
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
        });

        return redirect()->route('user.tugas.index')->with('success', 'Tugas & notifikasi pengingat berhasil dibuat!');
    }

    public function toggleStatus($id)
    {
        $tugas = Tugas::where('user_id', Auth::id())->findOrFail($id);
        $tugas->status = $tugas->status === 'selesai' ? 'belum' : 'selesai';
        $tugas->save();

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function toggleSubTugas($id)
    {
        $sub = SubTugas::whereHas('tugas', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $sub->is_done = !$sub->is_done;
        $sub->save();

        return back()->with('success', 'Checklist sub-tugas diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::where('user_id', Auth::id())->findOrFail($id);
        $tugas->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function exportPdf()
    {
        $tugasList = Tugas::with(['kategori', 'subTugas'])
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
