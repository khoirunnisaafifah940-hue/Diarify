<?php

namespace App\Http\Controllers;

use App\Models\AsesmenWellbeing;
use App\Models\Jurnal;
use App\Models\Mood;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $moodFilter = $request->query('mood_id');
        $sort = $request->query('sort', 'desc');

        $query = Jurnal::with(['mood', 'asesmen'])
            ->where('user_id', $userId)
            ->orderBy('tanggal', $sort === 'asc' ? 'asc' : 'desc')
            ->orderBy('id', 'desc');

        if ($moodFilter) {
            $query->where('mood_id', $moodFilter);
        }

        $jurnals = $query->get();
        $moods = Mood::all();
        $bulanIniCount = Jurnal::where('user_id', $userId)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        $latestAsesmen = AsesmenWellbeing::with('mood')
            ->where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();

        return view('user.jurnal.index', compact(
            'jurnals',
            'moods',
            'moodFilter',
            'sort',
            'bulanIniCount',
            'latestAsesmen'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mood_id' => ['required', 'exists:moods,id'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string'],
            'deteksi_emosi_ai' => ['nullable', 'string', 'max:100'],
            'asesmen_id' => ['nullable', 'exists:asesmen_wellbeing,id'],
        ]);

        $asesmenId = null;
        if (! empty($validated['asesmen_id'])) {
            $asesmen = AsesmenWellbeing::where('user_id', Auth::id())->find($validated['asesmen_id']);
            $asesmenId = $asesmen?->id;
        }

        Jurnal::create([
            'user_id' => Auth::id(),
            'mood_id' => $validated['mood_id'],
            'asesmen_id' => $asesmenId,
            'judul' => $validated['judul'],
            'tanggal' => $validated['tanggal'],
            'isi' => $validated['isi'],
            'deteksi_emosi_ai' => $validated['deteksi_emosi_ai'] ?? null,
        ]);

        return redirect()->route('user.jurnal.index')->with('success', 'Catatan jurnal berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $jurnal = Jurnal::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mood_id' => ['required', 'exists:moods,id'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string'],
        ]);

        $jurnal->update($validated);

        return redirect()->route('user.jurnal.index')->with('success', 'Catatan jurnal diperbarui.');
    }

    public function destroy($id)
    {
        $jurnal = Jurnal::where('user_id', Auth::id())->findOrFail($id);
        $jurnal->delete();

        return back()->with('success', 'Catatan jurnal dihapus.');
    }

    public function exportPdf()
    {
        $jurnals = Jurnal::with('mood')
            ->where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = Pdf::loadView('exports.jurnal_pdf', [
            'jurnals' => $jurnals,
            'user' => Auth::user(),
        ]);

        return $pdf->download('Laporan-Jurnal-Diarify.pdf');
    }
}
