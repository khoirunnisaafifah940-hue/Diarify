<?php

namespace App\Http\Controllers;

use App\Models\AsesmenWellbeing;
use App\Models\JawabanAsesmen;
use App\Models\Jurnal;
use App\Models\Mood;
use App\Models\PertanyaanAsesmen;
use App\Models\Tugas;
use App\Services\EmotionalWellBeingAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WellBeingController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $pertanyaans = PertanyaanAsesmen::where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $riwayat = AsesmenWellbeing::with('mood')
            ->where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $latest = $riwayat->first();
        $chartRows = $riwayat->reverse()->values();
        $moods = Mood::all();

        $avgWho5 = $riwayat->count() > 0 ? (int) round($riwayat->avg('skor_who5')) : null;

        return view('user.wellbeing.index', compact(
            'pertanyaans',
            'riwayat',
            'latest',
            'chartRows',
            'moods',
            'avgWho5'
        ));
    }

    public function store(Request $request, EmotionalWellBeingAnalyzer $analyzer)
    {
        $pertanyaans = PertanyaanAsesmen::where('is_active', true)->orderBy('urutan')->get();

        $rules = [
            'tanggal' => ['required', 'date'],
            'refleksi_teks' => ['nullable', 'string', 'max:3000'],
            'jawaban' => ['required', 'array'],
        ];

        foreach ($pertanyaans as $p) {
            $rules["jawaban.{$p->id}"] = ['required', 'integer', 'min:0', 'max:5'];
        }

        $validated = $request->validate($rules);

        $userId = Auth::id();
        $pendingTugasCount = Tugas::where('user_id', $userId)->where('status', 'belum')->count();

        $result = $analyzer->evaluateAssessment(
            $validated['jawaban'],
            $pertanyaans,
            $validated['refleksi_teks'] ?? null,
            $pendingTugasCount
        );

        $asesmen = DB::transaction(function () use ($userId, $validated, $pertanyaans, $result) {
            $record = AsesmenWellbeing::create([
                'user_id' => $userId,
                'mood_id' => $result['mood_id'],
                'skor_who5' => $result['skor_who5'],
                'skor_positif' => $result['skor_positif'],
                'skor_negatif' => $result['skor_negatif'],
                'affect_balance' => $result['affect_balance'],
                'tingkat_wellbeing' => $result['tingkat_wellbeing'],
                'emosi_terdeteksi' => $result['emosi_terdeteksi'],
                'confidence_ai' => $result['confidence_ai'],
                'refleksi_teks' => $validated['refleksi_teks'] ?? null,
                'pemicu_terdeteksi' => $result['pemicu_terdeteksi'],
                'analisis_ai' => $result['analisis_ai'],
                'rekomendasi_ai' => $result['rekomendasi_ai'],
                'sumber_ai' => $result['sumber_ai'],
                'tanggal' => $validated['tanggal'],
            ]);

            foreach ($pertanyaans as $p) {
                JawabanAsesmen::create([
                    'asesmen_id' => $record->id,
                    'pertanyaan_id' => $p->id,
                    'skor' => (int) $validated['jawaban'][$p->id],
                ]);
            }

            return $record;
        });

        return redirect()
            ->route('user.wellbeing.index')
            ->with('success', "Asesmen selesai! Emosi terdeteksi: {$asesmen->emosi_terdeteksi} (Skor WHO-5: {$asesmen->skor_who5}/100).");
    }

    public function analyzeText(Request $request, EmotionalWellBeingAnalyzer $analyzer)
    {
        $validated = $request->validate([
            'isi' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        $pendingCount = Tugas::where('user_id', Auth::id())->where('status', 'belum')->count();
        $analysis = $analyzer->analyzeFreeText($validated['isi'], $pendingCount);

        return response()->json($analysis);
    }

    public function simpanKeJurnal(Request $request, $id)
    {
        $asesmen = AsesmenWellbeing::with('mood')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($asesmen->jurnal) {
            return redirect()->route('user.jurnal.index')->with('success', 'Asesmen ini sudah tersimpan di Jurnal Saya.');
        }

        $fallbackMoodId = $asesmen->mood_id ?? Mood::query()->value('id');
        if (! $fallbackMoodId) {
            return back()->withErrors(['mood' => 'Master emosi belum tersedia.']);
        }

        $isi = trim((string) $asesmen->refleksi_teks);
        if ($isi === '') {
            $isi = "Check-in Emotional Well-Being (WHO-5: {$asesmen->skor_who5}/100, Affect Balance: {$asesmen->affect_balance}).\n\nAnalisis Emosi: {$asesmen->analisis_ai}";
        } else {
            $isi .= "\n\n---\n[Ringkasan Asesmen Well-Being: WHO-5 {$asesmen->skor_who5}/100 • Emosi: {$asesmen->emosi_terdeteksi}]\n{$asesmen->analisis_ai}";
        }

        Jurnal::create([
            'user_id' => Auth::id(),
            'mood_id' => $fallbackMoodId,
            'asesmen_id' => $asesmen->id,
            'judul' => "Refleksi Well-Being: {$asesmen->emosi_terdeteksi}",
            'isi' => $isi,
            'deteksi_emosi_ai' => $asesmen->emosi_terdeteksi,
            'tanggal' => $asesmen->tanggal,
        ]);

        return redirect()->route('user.jurnal.index')->with('success', 'Hasil asesmen Emotional Well-Being berhasil disimpan ke Jurnal Saya!');
    }
}
