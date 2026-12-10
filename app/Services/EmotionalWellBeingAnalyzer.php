<?php

namespace App\Services;

use App\Models\Mood;
use App\Models\PertanyaanAsesmen;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class EmotionalWellBeingAnalyzer
{
    /**
     * Profil klaster emosi berdasarkan Circumplex Model of Affect (Russell, 1980)
     * yang dipetakan ke tabel master moods.
     */
    private const EMOTION_PROFILES = [
        'antusias' => [
            'label' => 'Bahagia & Antusias',
            'mood_candidates' => ['Senang', 'Bangga', 'Bahagia & Antusias', 'Semangat'],
            'valence' => 'positif',
            'arousal' => 'tinggi',
            'keywords' => [
                'senang' => 3, 'bahagia' => 4, 'gembira' => 3, 'seru' => 2,
                'semangat' => 3, 'antusias' => 4, 'bangga' => 4, 'puas' => 3,
                'berhasil' => 3, 'sukses' => 3, 'lega' => 2, 'asik' => 2,
                'happy' => 3, 'excited' => 3, 'keren' => 2, 'lancar' => 2,
            ],
            'rekomendasi' => 'Pertahankan momentum positifmu! Rayakan pencapaian kecil hari ini, bagikan energi baik ke teman atau jurnal harianmu, dan tetap jaga pola istirahat agar konsistensimu terjaga.',
        ],
        'tenang' => [
            'label' => 'Tenang & Seimbang',
            'mood_candidates' => ['Tenang', 'Tenang & Seimbang', 'Syukur'],
            'valence' => 'positif',
            'arousal' => 'rendah',
            'keywords' => [
                'tenang' => 4, 'damai' => 3, 'santai' => 3, 'nyaman' => 3,
                'syukur' => 3, 'bersyukur' => 4, 'stabil' => 3, 'fokus' => 2,
                'rileks' => 3, 'adem' => 2, 'cukup' => 1, 'aman' => 2,
                'terkendali' => 3, 'kalem' => 3,
            ],
            'rekomendasi' => 'Kondisi emosionalmu sedang stabil dan seimbang. Ini waktu yang ideal untuk mencicil tugas prioritas secara bertahap atau melakukan refleksi singkat di jurnal.',
        ],
        'lelah' => [
            'label' => 'Lelah Emosional / Burnout',
            'mood_candidates' => ['Lelah', 'Lelah / Burnout'],
            'valence' => 'negatif',
            'arousal' => 'rendah',
            'keywords' => [
                'lelah' => 4, 'capek' => 4, 'cape' => 4, 'ngantuk' => 3,
                'letih' => 3, 'burnout' => 5, 'pusing' => 3, 'penat' => 4,
                'bosan' => 2, 'jenuh' => 3, 'tepar' => 4, 'numpuk' => 3,
                'kewalahan' => 4, 'berat' => 2, 'kuras' => 3, 'lesu' => 3,
            ],
            'rekomendasi' => 'Tubuh dan pikiranmu sedang memberi sinyal butuh jeda. Gunakan teknik Pomodoro (25 menit fokus, 5 menit istirahat), pecah tugas besar menjadi sub-tugas kecil, dan prioritaskan tidur 7–8 jam malam ini.',
        ],
        'cemas' => [
            'label' => 'Cemas & Tertekan',
            'mood_candidates' => ['Cemas', 'Cemas / Tertekan', 'Tertekan'],
            'valence' => 'negatif',
            'arousal' => 'tinggi',
            'keywords' => [
                'cemas' => 4, 'khawatir' => 4, 'takut' => 3, 'panik' => 4,
                'deg-degan' => 3, 'stres' => 4, 'stress' => 4, 'tertekan' => 4,
                'overthinking' => 5, 'bingung' => 2, 'gelisah' => 4, 'gugup' => 3,
                'deadline' => 2, 'mepet' => 3, 'ujian' => 2, 'remedial' => 3,
                'nilai' => 2, 'takut gagal' => 4,
            ],
            'rekomendasi' => 'Tarik napas perlahan dengan teknik 4-4-6 (tarik 4 detik, tahan 4 detik, hembuskan 6 detik) untuk menenangkan diri. Pilih 1 tugas paling mendesak saja untuk diselesaikan lebih dulu, dan jangan ragu berdiskusi dengan guru jika butuh arahan.',
        ],
        'sedih' => [
            'label' => 'Sedih & Kurang Berenergi',
            'mood_candidates' => ['Sedih', 'Sedih / Murung'],
            'valence' => 'negatif',
            'arousal' => 'rendah',
            'keywords' => [
                'sedih' => 4, 'kecewa' => 4, 'nangis' => 4, 'menangis' => 4,
                'hampa' => 4, 'kesepian' => 4, 'sendiri' => 2, 'murung' => 4,
                'down' => 3, 'gagal' => 3, 'putus asa' => 5, 'males' => 2,
                'malas' => 2, 'hilang semangat' => 4, 'minder' => 3,
            ],
            'rekomendasi' => 'Perasaan sedih atau kecewa itu wajar dirasakan. Beri dirimu ruang tanpa menghakimi, lakukan aktivitas kecil yang menenangkan, dan pertimbangkan untuk bercerita kepada teman dekat, orang tua, atau guru BK.',
        ],
        'frustrasi' => [
            'label' => 'Frustrasi & Kesal',
            'mood_candidates' => ['Kesal', 'Frustrasi', 'Marah'],
            'valence' => 'negatif',
            'arousal' => 'tinggi',
            'keywords' => [
                'kesal' => 4, 'marah' => 4, 'sebel' => 4, 'bete' => 3,
                'jengkel' => 4, 'ribet' => 3, 'susah' => 2, 'nyebelin' => 3,
                'muak' => 4, 'emosi' => 3, 'error' => 2, 'gagal terus' => 4,
            ],
            'rekomendasi' => 'Saat rasa kesal memuncak, beri jeda 10 menit dari layar atau pemicunya. Minum air putih, gerakkan badan sebentar, lalu tuliskan akar masalahnya secara objektif agar pikiran kembali jernih.',
        ],
    ];

    /**
     * Evaluasi hasil asesmen Emotional Well-Being (WHO-5 + SPANE + refleksi teks).
     *
     * @param  array<int, int>  $jawabanByPertanyaanId
     */
    public function evaluateAssessment(
        array $jawabanByPertanyaanId,
        Collection $pertanyaanList,
        ?string $refleksiTeks = null,
        int $pendingTugasCount = 0
    ): array {
        $who5Raw = 0;
        $spanePosRaw = 0;
        $spaneNegRaw = 0;
        $negItemScores = [
            'SPANE_N1' => 0,
            'SPANE_N2' => 0,
            'SPANE_N3' => 0,
        ];

        /** @var PertanyaanAsesmen $item */
        foreach ($pertanyaanList as $item) {
            $skor = (int) ($jawabanByPertanyaanId[$item->id] ?? 0);
            $skor = max(0, min(5, $skor));

            if ($item->instrumen === 'WHO-5') {
                $who5Raw += $skor;
            } elseif ($item->instrumen === 'SPANE-P') {
                $spanePosRaw += $skor;
            } elseif ($item->instrumen === 'SPANE-N') {
                $spaneNegRaw += $skor;
                if (array_key_exists($item->kode_item, $negItemScores)) {
                    $negItemScores[$item->kode_item] = $skor;
                }
            }
        }

        $skorWho5 = min(100, $who5Raw * 4);
        $affectBalance = $spanePosRaw - $spaneNegRaw;
        $tingkatWellbeing = $this->classifyWellbeingLevel($skorWho5, $affectBalance);

        $hasil = $this->runAffectiveAnalysis(
            $skorWho5,
            $spanePosRaw,
            $spaneNegRaw,
            $affectBalance,
            $negItemScores,
            $tingkatWellbeing,
            $refleksiTeks,
            $pendingTugasCount
        );

        $mood = $this->resolveMoodModel($hasil['emosi_key'], $hasil['emosi_terdeteksi']);

        return [
            'mood_id' => $mood?->id,
            'skor_who5' => $skorWho5,
            'skor_positif' => $spanePosRaw,
            'skor_negatif' => $spaneNegRaw,
            'affect_balance' => $affectBalance,
            'tingkat_wellbeing' => $tingkatWellbeing,
            'emosi_terdeteksi' => $hasil['emosi_terdeteksi'],
            'confidence_ai' => $hasil['confidence_ai'],
            'pemicu_terdeteksi' => $hasil['pemicu_terdeteksi'],
            'analisis_ai' => $hasil['analisis_ai'],
            'rekomendasi_ai' => $hasil['rekomendasi_ai'],
            'sumber_ai' => 'Sistem Asesmen Diarify',
        ];
    }

    /**
     * Deteksi emosi cepat dari teks cerita jurnal.
     */
    public function analyzeFreeText(string $text, int $pendingTugasCount = 0): array
    {
        $text = trim($text);
        $nlp = $this->scoreIndonesianText($text);
        arsort($nlp['scores']);

        $topKey = array_key_first($nlp['scores']);
        $topScore = $nlp['scores'][$topKey] ?? 0;

        if ($topScore <= 0) {
            $topKey = 'tenang';
            $confidence = 68;
        } else {
            $totalSignal = max(1, array_sum($nlp['scores']));
            $confidence = min(95, max(72, (int) round(65 + ($topScore / $totalSignal) * 30)));
        }

        $profile = self::EMOTION_PROFILES[$topKey];
        $mood = $this->resolveMoodModel($topKey, $profile['label']);
        $pemicu = $this->detectTriggers($text, $pendingTugasCount);

        $analisis = $topScore > 0
            ? "Berdasarkan analisis kata dan nada emosional pada tulisanmu, terdeteksi kecenderungan emosi {$profile['label']} (valensi {$profile['valence']})."
            : "Tulisanmu tampak netral dan terkendali, mengarah pada kondisi {$profile['label']}.";

        if (! empty($pemicu)) {
            $analisis .= ' Pemicu yang teridentifikasi: ' . implode(', ', $pemicu) . '.';
        }

        return [
            'mood_id' => $mood?->id,
            'mood_nama' => $mood?->nama_mood ?? $profile['label'],
            'mood_emoji' => $mood?->emoji ?? '😌',
            'emosi_terdeteksi' => $profile['label'],
            'valence' => $profile['valence'],
            'arousal' => $profile['arousal'],
            'confidence_ai' => $confidence,
            'pemicu_terdeteksi' => $pemicu,
            'analisis_ai' => $analisis,
            'rekomendasi_ai' => $profile['rekomendasi'],
        ];
    }

    private function classifyWellbeingLevel(int $skorWho5, int $affectBalance): string
    {
        if ($skorWho5 >= 72 && $affectBalance >= 3) {
            return 'Sejahtera';
        }

        if ($skorWho5 >= 50 && $affectBalance >= -2) {
            return 'Seimbang';
        }

        if ($skorWho5 >= 32) {
            return 'Perlu Perhatian';
        }

        return 'Rentan';
    }

    private function runAffectiveAnalysis(
        int $skorWho5,
        int $spanePosRaw,
        int $spaneNegRaw,
        int $affectBalance,
        array $negItemScores,
        string $tingkatWellbeing,
        ?string $refleksiTeks,
        int $pendingTugasCount
    ): array {
        $text = trim((string) $refleksiTeks);
        $nlp = $this->scoreIndonesianText($text);
        $scores = $nlp['scores'];

        if ($skorWho5 >= 72 && $affectBalance >= 2) {
            $scores['antusias'] += 5;
            $scores['tenang'] += 3;
        } elseif ($skorWho5 >= 50 && $affectBalance >= -1) {
            $scores['tenang'] += 5;
            $scores['antusias'] += 2;
        }

        if ($spaneNegRaw >= 7 || $skorWho5 < 50) {
            $scores['cemas'] += ($negItemScores['SPANE_N1'] ?? 0) * 1.6;
            $scores['lelah'] += ($negItemScores['SPANE_N2'] ?? 0) * 1.6;
            $scores['sedih'] += ($negItemScores['SPANE_N3'] ?? 0) * 1.5;

            if ($negItemScores['SPANE_N3'] >= 4) {
                $scores['frustrasi'] += 2;
            }
        }

        if ($pendingTugasCount >= 4 && $spaneNegRaw > $spanePosRaw) {
            $scores['cemas'] += 1.5;
            $scores['lelah'] += 1.5;
        }

        arsort($scores);
        $dominantKey = array_key_first($scores);
        $topVal = (float) ($scores[$dominantKey] ?? 0);

        if ($topVal <= 0) {
            $dominantKey = $skorWho5 >= 55 ? 'tenang' : 'lelah';
            $confidence = 78;
        } else {
            $sumAll = max(1.0, array_sum($scores));
            $ratio = $topVal / $sumAll;
            $hasTextBonus = $text !== '' ? 6 : 0;
            $confidence = min(96, max(74, (int) round(68 + ($ratio * 24) + $hasTextBonus)));
        }

        $profile = self::EMOTION_PROFILES[$dominantKey];
        $pemicu = $this->detectTriggers($text, $pendingTugasCount, $skorWho5, $negItemScores);

        $who5Note = $skorWho5 < 50
            ? "Skor WHO-5 kamu berada di angka {$skorWho5}/100 (di bawah ambang batas kesejahteraan optimal 50), menandakan energi psikologismu sedang menurun."
            : "Skor WHO-5 kamu tercatat {$skorWho5}/100 dengan Affect Balance {$this->formatSigned($affectBalance)} ({$tingkatWellbeing}).";

        $textSnippet = $text !== ''
            ? ' Dari refleksi tulisanmu, terdeteksi sinyal perasaan yang mengarah pada kondisi ' . strtolower($profile['label']) . '.'
            : ' Berdasarkan pola jawaban instrumen WHO-5 & SPANE, kondisi emosionalmu paling sesuai dengan kategori ' . $profile['label'] . '.';

        $triggerText = ! empty($pemicu)
            ? ' Faktor yang paling memengaruhi: ' . implode(', ', $pemicu) . '.'
            : '';

        $rekomendasi = $profile['rekomendasi'];
        if ($pendingTugasCount > 0 && in_array($dominantKey, ['cemas', 'lelah', 'frustrasi'], true)) {
            $rekomendasi .= " Saat ini kamu memiliki {$pendingTugasCount} tugas aktif—mulailah dari 1 sub-tugas paling mudah selama 15 menit agar beban terasa lebih ringan.";
        }

        return [
            'emosi_key' => $dominantKey,
            'emosi_terdeteksi' => $profile['label'],
            'confidence_ai' => $confidence,
            'pemicu_terdeteksi' => $pemicu,
            'analisis_ai' => $who5Note . $textSnippet . $triggerText,
            'rekomendasi_ai' => $rekomendasi,
        ];
    }

    private function scoreIndonesianText(string $text): array
    {
        $scores = array_fill_keys(array_keys(self::EMOTION_PROFILES), 0.0);
        if ($text === '') {
            return ['scores' => $scores];
        }

        $normalized = Str::lower($text);
        $clean = preg_replace('/[^\p{L}\p{N}\s\-]/u', ' ', $normalized) ?? $normalized;
        $tokens = preg_split('/\s+/', trim($clean)) ?: [];

        $negations = ['tidak', 'tak', 'nggak', 'enggak', 'gak', 'ga', 'kurang', 'belum', 'bukan'];
        $intensifiers = ['banget', 'sangat', 'sekali', 'parah', 'super', 'terlalu', 'bgt'];

        foreach (self::EMOTION_PROFILES as $key => $profile) {
            foreach ($profile['keywords'] as $kw => $weight) {
                if (str_contains($kw, ' ') && str_contains($clean, $kw)) {
                    $scores[$key] += $weight * 1.25;
                }
            }
        }

        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $word = $tokens[$i];
            $prev1 = $tokens[$i - 1] ?? '';
            $prev2 = $tokens[$i - 2] ?? '';
            $next1 = $tokens[$i + 1] ?? '';

            $isNegated = in_array($prev1, $negations, true) || in_array($prev2, $negations, true);
            $hasIntensifier = in_array($prev1, $intensifiers, true) || in_array($next1, $intensifiers, true);
            $mult = $hasIntensifier ? 1.4 : 1.0;

            foreach (self::EMOTION_PROFILES as $key => $profile) {
                if (isset($profile['keywords'][$word])) {
                    $w = $profile['keywords'][$word] * $mult;
                    if ($isNegated) {
                        if ($profile['valence'] === 'positif') {
                            $scores['sedih'] += $w * 0.7;
                        } else {
                            $scores['tenang'] += $w * 0.4;
                        }
                    } else {
                        $scores[$key] += $w;
                    }
                }
            }
        }

        return ['scores' => $scores];
    }

    private function detectTriggers(
        string $text,
        int $pendingTugasCount,
        int $skorWho5 = 60,
        array $negItemScores = []
    ): array {
        $triggers = [];
        $lower = Str::lower($text);

        if (preg_match('/(tugas|pr|deadline|projek|proyek|project|ujian|ulangan|remedial|nilai|belajar|sekolah|kelas)/u', $lower)) {
            $triggers[] = 'Beban Akademik & Tugas Sekolah';
        } elseif ($pendingTugasCount >= 3 && $skorWho5 < 60) {
            $triggers[] = "Tanggungan {$pendingTugasCount} Tugas Aktif";
        }

        if (preg_match('/(tidur|ngantuk|begadang|capek|lelah|sakit|pusing|istirahat)/u', $lower) || ($negItemScores['SPANE_N2'] ?? 0) >= 4) {
            $triggers[] = 'Kelelahan & Kebutuhan Istirahat';
        }

        if (preg_match('/(teman|sahabat|keluarga|orang tua|guru|pacar|sendiri|kesepian|konflik)/u', $lower)) {
            $triggers[] = 'Interaksi Sosial & Relasi';
        }

        if (preg_match('/(berhasil|selesai|lulus|bangga|apresiasi|pujian|lancar|senang)/u', $lower)) {
            $triggers[] = 'Pencapaian & Progres Positif';
        }

        if (empty($triggers) && ($negItemScores['SPANE_N1'] ?? 0) >= 3) {
            $triggers[] = 'Tekanan Pikiran / Kekhawatiran';
        }

        return array_values(array_unique($triggers));
    }

    private function resolveMoodModel(?string $emosiKey, string $label): ?Mood
    {
        $moods = Mood::all();
        if ($moods->isEmpty()) {
            return null;
        }

        $candidates = $emosiKey && isset(self::EMOTION_PROFILES[$emosiKey])
            ? self::EMOTION_PROFILES[$emosiKey]['mood_candidates']
            : [$label];

        foreach ($candidates as $candidate) {
            $found = $moods->first(fn (Mood $m) => Str::lower($m->nama_mood) === Str::lower($candidate));
            if ($found) {
                return $found;
            }
        }

        $valence = $emosiKey && isset(self::EMOTION_PROFILES[$emosiKey])
            ? self::EMOTION_PROFILES[$emosiKey]['valence']
            : 'netral';

        return $moods->first(fn (Mood $m) => $m->valence === $valence) ?? $moods->first();
    }

    private function formatSigned(int $val): string
    {
        return $val > 0 ? "+{$val}" : (string) $val;
    }
}
