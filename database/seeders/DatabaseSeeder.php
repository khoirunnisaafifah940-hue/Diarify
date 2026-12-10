<?php

namespace Database\Seeders;

use App\Models\Acara;
use App\Models\AsesmenWellbeing;
use App\Models\JawabanAsesmen;
use App\Models\Jurnal;
use App\Models\Kategori;
use App\Models\Mood;
use App\Models\PertanyaanAsesmen;
use App\Models\Quote;
use App\Models\SubTugas;
use App\Models\Tugas;
use App\Models\TugasSekolah;
use App\Models\User;
use App\Services\EmotionalWellBeingAnalyzer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::create([
            'name' => 'Ibu Guru / Admin Diarify',
            'email' => 'admin@diarify.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $afifah = User::create([
            'name' => 'Afifah Khoirunnisa',
            'email' => 'afifah@diarify.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $siswa2 = User::create([
            'name' => 'Raka Pratama',
            'email' => 'raka@diarify.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        Quote::insert([
            [
                'kalimat' => 'Langkah kecil yang konsisten setiap hari akan membawamu pada pencapaian besar.',
                'penulis' => 'Diarify Daily',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kalimat' => 'Mengenali emosi diri sendiri adalah langkah pertama menuju kesejahteraan belajar.',
                'penulis' => 'Tim BK & Diarify',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Master Emosi berbasis Circumplex Model of Affect (Valence x Arousal)
        $moodSenang = Mood::create([
            'nama_mood' => 'Senang',
            'emoji' => '😄',
            'valence' => 'positif',
            'arousal' => 'tinggi',
            'warna_badge' => '#16A34A',
            'deskripsi_emosi' => 'Antusias, bahagia, berenergi positif.',
        ]);
        $moodTenang = Mood::create([
            'nama_mood' => 'Tenang',
            'emoji' => '😌',
            'valence' => 'positif',
            'arousal' => 'rendah',
            'warna_badge' => '#2563EB',
            'deskripsi_emosi' => 'Damai, rileks, stabil dan fokus.',
        ]);
        $moodLelah = Mood::create([
            'nama_mood' => 'Lelah',
            'emoji' => '😴',
            'valence' => 'negatif',
            'arousal' => 'rendah',
            'warna_badge' => '#D97706',
            'deskripsi_emosi' => 'Kelelahan fisik atau mental (burnout).',
        ]);
        $moodCemas = Mood::create([
            'nama_mood' => 'Cemas',
            'emoji' => '😰',
            'valence' => 'negatif',
            'arousal' => 'tinggi',
            'warna_badge' => '#DC2626',
            'deskripsi_emosi' => 'Khawatir, gelisah, tertekan oleh deadline.',
        ]);
        $moodSedih = Mood::create([
            'nama_mood' => 'Sedih',
            'emoji' => '😢',
            'valence' => 'negatif',
            'arousal' => 'rendah',
            'warna_badge' => '#4B5563',
            'deskripsi_emosi' => 'Murung, kecewa, energi emosional rendah.',
        ]);
        Mood::create([
            'nama_mood' => 'Kesal',
            'emoji' => '😤',
            'valence' => 'negatif',
            'arousal' => 'tinggi',
            'warna_badge' => '#991B1B',
            'deskripsi_emosi' => 'Frustrasi, jengkel, atau emosi memuncak.',
        ]);

        // Instrumen Asesmen Emotional Well-Being (WHO-5 + SPANE Diener)
        $items = [
            ['WHO5_1', 'WHO-5', 'Vitalitas Emosional', 'Saya merasa ceria dan bersemangat dalam menjalani aktivitas hari ini.', 1],
            ['WHO5_2', 'WHO-5', 'Ketenangan Batin', 'Saya merasa tenang, rileks, dan pikiran terasa cukup lega.', 2],
            ['WHO5_3', 'WHO-5', 'Energi & Aktivitas', 'Saya merasa aktif, bertenaga, dan siap mengikuti pelajaran atau mengerjakan tugas.', 3],
            ['WHO5_4', 'WHO-5', 'Kualitas Istirahat', 'Saya bangun pagi dengan perasaan segar dan cukup beristirahat.', 4],
            ['WHO5_5', 'WHO-5', 'Makna & Keterlibatan', 'Keseharian saya terasa menarik dan penuh hal positif yang membuat saya antusias.', 5],
            ['SPANE_P1', 'SPANE-P', 'Afek Positif Umum', 'Saya merasakan perasaan positif, senang, atau nyaman hari ini.', 6],
            ['SPANE_P2', 'SPANE-P', 'Kepercayaan Diri', 'Saya merasa puas atau bangga terhadap usaha yang sudah saya lakukan.', 7],
            ['SPANE_P3', 'SPANE-P', 'Dukungan Sosial', 'Saya merasa diterima, dihargai, atau didukung oleh orang di sekitar saya.', 8],
            ['SPANE_N1', 'SPANE-N', 'Kecemasan & Kekhawatiran', 'Saya merasa cemas, khawatir, atau overthinking menghadapi tugas/ujian.', 9],
            ['SPANE_N2', 'SPANE-N', 'Kelelahan & Tekanan', 'Saya merasa tertekan, kewalahan, atau lelah secara mental (burnout).', 10],
            ['SPANE_N3', 'SPANE-N', 'Kesedihan & Frustrasi', 'Saya merasa sedih, kecewa, kesal, atau kehilangan motivasi belajar.', 11],
        ];

        $pertanyaans = collect();
        foreach ($items as [$kode, $instrumen, $dimensi, $teks, $urutan]) {
            $pertanyaans->push(PertanyaanAsesmen::create([
                'kode_item' => $kode,
                'instrumen' => $instrumen,
                'dimensi' => $dimensi,
                'pertanyaan' => $teks,
                'urutan' => $urutan,
                'is_active' => true,
            ]));
        }

        // Kategori Siswa
        $katSekolahAfifah = Kategori::create(['user_id' => $afifah->id, 'nama_kategori' => 'Sekolah', 'warna_label' => '#7A1C1C']);
        $katPribadiAfifah = Kategori::create(['user_id' => $afifah->id, 'nama_kategori' => 'Pribadi', 'warna_label' => '#2E7D32']);
        $katSekolahRaka = Kategori::create(['user_id' => $siswa2->id, 'nama_kategori' => 'Sekolah', 'warna_label' => '#7A1C1C']);

        // Tugas Sekolah dari Guru (Admin)
        $ts1 = TugasSekolah::create([
            'guru_id' => $guru->id,
            'judul_tugas' => 'Laporan Analisis Regresi & Grafik',
            'mata_pelajaran' => 'Matematika',
            'deskripsi' => 'Rekap data kuesioner 70 siswa dan buat scatter plot di Excel/Spreadsheet.',
            'deadline' => now()->addDays(2)->setTime(15, 0),
            'target_siswa' => 'semua',
            'rincian_sub_tugas' => ['Rekap data kuesioner 70 siswa', 'Buat grafik scatter plot di Excel'],
        ]);

        $ts2 = TugasSekolah::create([
            'guru_id' => $guru->id,
            'judul_tugas' => 'Revisi Projek Diarify (CBT & ERD)',
            'mata_pelajaran' => 'Pemrograman Web (PPLG)',
            'deskripsi' => 'Implementasikan modul Tugas Guru-Siswa, Asesmen Emotional Well-Being, dan dokumentasi ERD.',
            'deadline' => now()->addDays(4)->setTime(23, 59),
            'target_siswa' => 'semua',
            'rincian_sub_tugas' => ['Cek migration & relasi database', 'Uji asesmen Emotional Well-Being', 'Export & kumpulkan ERD'],
        ]);

        foreach ([[$afifah, $katSekolahAfifah], [$siswa2, $katSekolahRaka]] as [$student, $kat]) {
            $t1 = Tugas::create([
                'user_id' => $student->id,
                'kategori_id' => $kat->id,
                'tugas_sekolah_id' => $ts1->id,
                'sumber_tugas' => 'guru',
                'mata_pelajaran' => $ts1->mata_pelajaran,
                'judul_tugas' => $ts1->judul_tugas,
                'deskripsi' => $ts1->deskripsi,
                'deadline' => $ts1->deadline,
                'status' => $student->id === $afifah->id ? 'selesai' : 'belum',
                'completed_at' => $student->id === $afifah->id ? now() : null,
            ]);
            foreach ($ts1->rincian_sub_tugas as $sub) {
                SubTugas::create(['tugas_id' => $t1->id, 'judul_sub' => $sub, 'is_done' => $student->id === $afifah->id]);
            }

            $t2 = Tugas::create([
                'user_id' => $student->id,
                'kategori_id' => $kat->id,
                'tugas_sekolah_id' => $ts2->id,
                'sumber_tugas' => 'guru',
                'mata_pelajaran' => $ts2->mata_pelajaran,
                'judul_tugas' => $ts2->judul_tugas,
                'deskripsi' => $ts2->deskripsi,
                'deadline' => $ts2->deadline,
                'status' => 'belum',
            ]);
            foreach ($ts2->rincian_sub_tugas as $i => $sub) {
                SubTugas::create(['tugas_id' => $t2->id, 'judul_sub' => $sub, 'is_done' => $i === 0 && $student->id === $afifah->id]);
            }
        }

        // Tugas Tambahan Pribadi milik Afifah
        $tugasPribadi = Tugas::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katPribadiAfifah->id,
            'sumber_tugas' => 'pribadi',
            'mata_pelajaran' => 'Persiapan Presentasi',
            'judul_tugas' => 'Latihan Presentasi CBT di Depan Cermin',
            'deskripsi' => 'Menyiapkan poin demo fitur guru, siswa, dan asesmen Emotional Well-Being.',
            'deadline' => now()->addDays(3)->setTime(19, 0),
            'status' => 'belum',
        ]);
        SubTugas::create(['tugas_id' => $tugasPribadi->id, 'judul_sub' => 'Siapkan slide ringkas alur ERD', 'is_done' => true]);
        SubTugas::create(['tugas_id' => $tugasPribadi->id, 'judul_sub' => 'Simulasi 5 menit', 'is_done' => false]);

        // Contoh Asesmen Emotional Well-Being
        $analyzer = app(EmotionalWellBeingAnalyzer::class);

        $jawabanAfifah = [];
        foreach ($pertanyaans as $p) {
            $jawabanAfifah[$p->id] = str_starts_with($p->kode_item, 'SPANE_N') ? 1 : 4;
        }
        $hasilAfifah = $analyzer->evaluateAssessment(
            $jawabanAfifah,
            $pertanyaans,
            'Hari ini aku merasa senang dan lega karena revisi tugas sekolah berjalan lancar dan mulai tertata rapi.',
            2
        );
        $asesmenAfifah = AsesmenWellbeing::create(array_merge($hasilAfifah, [
            'user_id' => $afifah->id,
            'refleksi_teks' => 'Hari ini aku merasa senang dan lega karena revisi tugas sekolah berjalan lancar dan mulai tertata rapi.',
            'tanggal' => now()->toDateString(),
        ]));
        foreach ($pertanyaans as $p) {
            JawabanAsesmen::create([
                'asesmen_id' => $asesmenAfifah->id,
                'pertanyaan_id' => $p->id,
                'skor' => $jawabanAfifah[$p->id],
            ]);
        }

        // Contoh Siswa 2 perlu perhatian (untuk demo monitoring Guru)
        $jawabanRaka = [];
        foreach ($pertanyaans as $p) {
            $jawabanRaka[$p->id] = str_starts_with($p->kode_item, 'SPANE_N') ? 4 : 2;
        }
        $hasilRaka = $analyzer->evaluateAssessment(
            $jawabanRaka,
            $pertanyaans,
            'Aku agak cemas dan capek karena deadline tugas minggu ini mepet.',
            2
        );
        $asesmenRaka = AsesmenWellbeing::create(array_merge($hasilRaka, [
            'user_id' => $siswa2->id,
            'refleksi_teks' => 'Aku agak cemas dan capek karena deadline tugas minggu ini mepet.',
            'tanggal' => now()->toDateString(),
        ]));
        foreach ($pertanyaans as $p) {
            JawabanAsesmen::create([
                'asesmen_id' => $asesmenRaka->id,
                'pertanyaan_id' => $p->id,
                'skor' => $jawabanRaka[$p->id],
            ]);
        }

        // Jurnal
        Jurnal::create([
            'user_id' => $afifah->id,
            'mood_id' => $asesmenAfifah->mood_id ?? $moodSenang->id,
            'asesmen_id' => $asesmenAfifah->id,
            'judul' => 'Hari yang produktif & terarah',
            'isi' => 'Hari ini selesai menyusun revisi fitur guru, siswa, dan asesmen emotional well-being. Senang banget!',
            'deteksi_emosi_ai' => $asesmenAfifah->emosi_terdeteksi,
            'tanggal' => now()->toDateString(),
        ]);

        Jurnal::create([
            'user_id' => $afifah->id,
            'mood_id' => $moodTenang->id,
            'judul' => 'Belajar instrumen WHO-5 & SPANE',
            'isi' => 'Membaca referensi psikologi tentang WHO-5 Well-Being Index dan SPANE untuk asesmen emosi siswa.',
            'deteksi_emosi_ai' => 'Tenang & Seimbang',
            'tanggal' => now()->subDay()->toDateString(),
        ]);

        // Acara
        Acara::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katSekolahAfifah->id,
            'nama_acara' => 'Presentasi Revisi CBT Diarify',
            'lokasi' => 'SMK Wikrama Bogor - Lab PPLG',
            'waktu_mulai' => now()->addDays(1)->setTime(8, 0),
            'waktu_selesai' => now()->addDays(1)->setTime(11, 30),
        ]);
    }
}
