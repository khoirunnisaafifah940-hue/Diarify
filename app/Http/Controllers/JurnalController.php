<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Mood;
use Barryvdh\DomPDF\Facade\Pdf;  //untuk mengubah view blade menjadi pdf
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $moodFilter = $request->query('mood_id'); //untuk mengambil filter id mood berdasarkan mood tertentu
        $sort = $request->query('sort', 'desc'); // di urutkan berdasarkan desc

        $query = Jurnal::with('mood')
            ->where('user_id', $userId)
            ->orderBy('tanggal', $sort === 'asc' ? 'asc' : 'desc'); //mengurutkan berdasarkan tanggal

        if ($moodFilter) {
            $query->where('mood_id', $moodFilter);
        }

        $jurnals = $query->get(); // hasil akhir
        $moods = Mood::all(); //seluruh pilihan mood
        $bulanIniCount = Jurnal::where('user_id', $userId) //menghitung jumlah jurnal milik user pada bulan dan tahun ini
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        return view('user.jurnal.index', compact('jurnals', 'moods', 'moodFilter', 'sort', 'bulanIniCount'));
    }

    public function store(Request $request) //meyimpan catatan jurnal baru
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mood_id' => ['required', 'exists:moods,id'],
            'tanggal' => ['required', 'date'],
            'isi' => ['required', 'string'],
        ]);

        Jurnal::create([
            'user_id' => Auth::id(), //otomatis
            'mood_id' => $validated['mood_id'],
            'judul' => $validated['judul'],
            'tanggal' => $validated['tanggal'],
            'isi' => $validated['isi'],
        ]);

        return redirect()->route('user.jurnal.index')->with('success', 'Catatan jurnal berhasil disimpan!');
    }

    public function update(Request $request, $id) //mengedit
    {
        $jurnal = Jurnal::where('user_id', Auth::id())->findOrFail($id); //404 not found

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

        $pdf = Pdf::loadView('exports.jurnal_pdf', [  //memanggil
            'jurnals' => $jurnals,
            'user' => Auth::user(),
        ]);

        return $pdf->download('Laporan-Jurnal-Diarify.pdf');
    }
}
