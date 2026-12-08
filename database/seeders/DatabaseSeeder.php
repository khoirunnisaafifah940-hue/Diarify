<?php

namespace Database\Seeders;

use App\Models\Acara;
use App\Models\Jurnal;
use App\Models\Kategori;
use App\Models\Mood;
use App\Models\Quote;
use App\Models\SubTugas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Diarify',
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

        Quote::insert([
            [
                'kalimat' => 'Langkah kecil yang konsisten setiap hari akan membawamu pada pencapaian besar.',
                'penulis' => 'Diarify Daily',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kalimat' => 'Jangan menunda pekerjaan hari ini, karena ketenangan esok hari dimulai dari sekarang.',
                'penulis' => 'Anonim',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kalimat' => 'Setiap catatan kecil adalah bukti bahwa kamu terus bertumbuh.',
                'penulis' => 'Tim Diarify',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $moodSenang = Mood::create(['nama_mood' => 'Senang', 'emoji' => '😄']);
        $moodBangga = Mood::create(['nama_mood' => 'Bangga', 'emoji' => '🤩']);
        $moodTenang = Mood::create(['nama_mood' => 'Tenang', 'emoji' => '😌']);
        $moodLelah  = Mood::create(['nama_mood' => 'Lelah', 'emoji' => '😴']);
        $moodSedih  = Mood::create(['nama_mood' => 'Sedih', 'emoji' => '😢']);

        $katSekolah = Kategori::create([
            'user_id' => $afifah->id,
            'nama_kategori' => 'Sekolah',
            'warna_label' => '#7A1C1C',
        ]);

        $katPribadi = Kategori::create([
            'user_id' => $afifah->id,
            'nama_kategori' => 'Pribadi',
            'warna_label' => '#2E7D32',
        ]);

        Jurnal::create([
            'user_id' => $afifah->id,
            'mood_id' => $moodSenang->id,
            'judul' => 'Hari yang produktif',
            'isi' => 'Hari ini selesai revisi proposal projek lebih cepat dari target, senang banget rasanya bisa cicil persiapan SAS RPL dengan rapi!',
            'tanggal' => now()->toDateString(),
        ]);

        Jurnal::create([
            'user_id' => $afifah->id,
            'mood_id' => $moodBangga->id,
            'judul' => 'ERD Diarify Akhirnya Selesai',
            'isi' => 'Berhasil menyusun 9 tabel lengkap dengan relasi dan trigger otomatis di database.',
            'tanggal' => now()->subDay()->toDateString(),
        ]);

        $tugas1 = Tugas::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katSekolah->id,
            'judul_tugas' => 'Mengumpulkan Tugas MTK',
            'deskripsi' => 'Mengerjakan analisis regresi bivariat dan grafik scatter plot.',
            'deadline' => now()->addDays(2),
            'status' => 'selesai',
        ]);

        SubTugas::create(['tugas_id' => $tugas1->id, 'judul_sub' => 'Rekap data kuesioner 70 siswa', 'is_done' => true]);
        SubTugas::create(['tugas_id' => $tugas1->id, 'judul_sub' => 'Buat grafik di Excel', 'is_done' => true]);

        $tugas2 = Tugas::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katSekolah->id,
            'judul_tugas' => 'Hafalan Rumus MTK & Projek SAS',
            'deskripsi' => 'Menyiapkan presentasi proyek Laravel Diarify untuk SAS Ganjil.',
            'deadline' => now()->addDays(3),
            'status' => 'belum',
        ]);

        SubTugas::create(['tugas_id' => $tugas2->id, 'judul_sub' => 'Cek seluruh migration & trigger', 'is_done' => true]);
        SubTugas::create(['tugas_id' => $tugas2->id, 'judul_sub' => 'Lengkapi Notion Engineering Docs', 'is_done' => false]);

        Acara::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katSekolah->id,
            'nama_acara' => 'Ujian Sumatif Akhir Semester',
            'lokasi' => 'SMK Wikrama Bogor - Lab PPLG',
            'waktu_mulai' => now()->addDays(1)->setTime(8, 0),
            'waktu_selesai' => now()->addDays(1)->setTime(11, 30),
        ]);

        Acara::create([
            'user_id' => $afifah->id,
            'kategori_id' => $katPribadi->id,
            'nama_acara' => 'Liburan bareng keluarga',
            'lokasi' => 'Puncak, Bogor',
            'waktu_mulai' => now()->addDays(5)->setTime(9, 0),
            'waktu_selesai' => now()->addDays(5)->setTime(17, 0),
        ]);
    }
}
