# ERD & Dokumentasi Revisi CBT — Diarify

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ TUGAS_SEKOLAH : "guru membuat (guru_id)"
    USERS ||--o{ TUGAS : "memiliki (user_id)"
    USERS ||--o{ KATEGORI : "memiliki (user_id)"
    USERS ||--o{ ACARA : "memiliki (user_id)"
    USERS ||--o{ JURNAL : "menulis (user_id)"
    USERS ||--o{ ASESMEN_WELLBEING : "mengisi (user_id)"
    USERS ||--o{ NOTIFIKASI : "menerima (user_id)"

    TUGAS_SEKOLAH ||--o{ TUGAS : "didistribusikan ke siswa (tugas_sekolah_id)"
    KATEGORI ||--o{ TUGAS : "mengelompokkan (kategori_id)"
    KATEGORI ||--o{ ACARA : "mengelompokkan (kategori_id)"
    TUGAS ||--o{ SUB_TUGAS : "memiliki rincian (tugas_id)"
    TUGAS ||--o{ NOTIFIKASI : "memicu pengingat (tugas_id)"
    ACARA ||--o{ NOTIFIKASI : "memicu pengingat (acara_id)"

    MOODS ||--o{ ASESMEN_WELLBEING : "emosi dominan terdeteksi (mood_id)"
    MOODS ||--o{ JURNAL : "label emosi jurnal (mood_id)"
    ASESMEN_WELLBEING ||--o{ JAWABAN_ASESMEN : "berisi jawaban butir (asesmen_id)"
    PERTANYAAN_ASESMEN ||--o{ JAWABAN_ASESMEN : "dijawab pada (pertanyaan_id)"
    ASESMEN_WELLBEING ||--o| JURNAL : "dapat disimpan ke jurnal (asesmen_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin (Guru) | user (Siswa)"
        timestamps created_at_updated_at
    }

    TUGAS_SEKOLAH {
        bigint id PK
        bigint guru_id FK
        string judul_tugas
        string mata_pelajaran
        text deskripsi
        datetime deadline
        enum target_siswa "semua | tertentu"
        json rincian_sub_tugas
    }

    TUGAS {
        bigint id PK
        bigint user_id FK
        bigint kategori_id FK
        bigint tugas_sekolah_id FK "nullable"
        enum sumber_tugas "guru | pribadi"
        string mata_pelajaran
        string judul_tugas
        text deskripsi
        datetime deadline
        enum status "belum | selesai"
        text catatan_siswa
        timestamp completed_at
    }

    SUB_TUGAS {
        bigint id PK
        bigint tugas_id FK
        string judul_sub
        boolean is_done
    }

    KATEGORI {
        bigint id PK
        bigint user_id FK
        string nama_kategori
        string warna_label
    }

    ACARA {
        bigint id PK
        bigint user_id FK
        bigint kategori_id FK
        string nama_acara
        string lokasi
        datetime waktu_mulai
        datetime waktu_selesai
    }

    NOTIFIKASI {
        bigint id PK
        bigint user_id FK
        bigint tugas_id FK "nullable"
        bigint acara_id FK "nullable"
        string judul_notif
        text pesan
        boolean is_read
    }

    MOODS {
        bigint id PK
        string nama_mood
        string emoji
        enum valence "positif | netral | negatif"
        enum arousal "rendah | sedang | tinggi"
        string warna_badge
        string deskripsi_emosi
    }

    PERTANYAAN_ASESMEN {
        bigint id PK
        string kode_item UK
        enum instrumen "WHO-5 | SPANE-P | SPANE-N"
        string dimensi
        text pertanyaan
        int urutan
        boolean is_active
    }

    ASESMEN_WELLBEING {
        bigint id PK
        bigint user_id FK
        bigint mood_id FK "nullable"
        tinyint skor_who5 "0..100"
        tinyint skor_positif "0..15"
        tinyint skor_negatif "0..15"
        smallint affect_balance "-15..+15"
        enum tingkat_wellbeing "Sejahtera | Seimbang | Perlu Perhatian | Rentan"
        string emosi_terdeteksi
        tinyint confidence_ai "0..100"
        text refleksi_teks
        json pemicu_terdeteksi
        text analisis_ai
        text rekomendasi_ai
        string sumber_ai
        date tanggal
    }

    JAWABAN_ASESMEN {
        bigint id PK
        bigint asesmen_id FK
        bigint pertanyaan_id FK
        tinyint skor "0..5"
    }

    JURNAL {
        bigint id PK
        bigint user_id FK
        bigint mood_id FK
        bigint asesmen_id FK "nullable"
        string judul
        text isi
        string deteksi_emosi_ai
        date tanggal
    }

    QUOTES {
        bigint id PK
        text kalimat
        string penulis
        enum status "aktif | nonaktif"
    }
```

## 2. Alur Fitur Revisi CBT

### A. Manajemen Tugas Guru (Admin) & Siswa (User)
1. **Guru (`role = admin`)**:
   - Masuk ke menu **Tugas Sekolah** (`/admin/tugas`), mengisi judul tugas, mata pelajaran, deadline, instruksi, checklist langkah pengerjaan, serta target (**Semua Siswa** atau **Siswa Tertentu**).
   - Data tersimpan di `tugas_sekolah`, lalu sistem otomatis mendistribusikan salinan tugas ke tabel `tugas` (`sumber_tugas = 'guru'`) dan `sub_tugas` untuk setiap siswa penerima.
   - Trigger MySQL `trg_after_insert_tugas` otomatis membuat entri pengingat di `notifikasi` untuk setiap siswa.
   - Guru dapat memantau siapa saja yang sudah `selesai` vs `belum` serta catatan progres siswa melalui `/admin/tugas/{id}`.
2. **Siswa (`role = user`)**:
   - Melihat daftar tugas dari guru (ditandai badge **Tugas Sekolah • Dari Guru**), mencentang sub-tugas, mengubah status selesai, serta menambahkan catatan progres untuk guru — namun **tidak dapat menghapus** tugas resmi dari guru.
   - Dapat menambahkan, mengedit, dan menghapus **Tugas Tambahan Saya** (`sumber_tugas = 'pribadi'`) sendiri.

### B. Referensi & Alat Asesmen Emotional Well-Being
1. **WHO-5 Well-Being Index (World Health Organization, 1998)**:
   - 5 butir pernyataan positif (skala 0–5), skor mentah `0–25` dikali `4` menjadi indeks `0–100`.
   - Skor `< 50` menjadi indikator awal kelelahan emosional / perlunya perhatian guru.
2. **SPANE — Scale of Positive and Negative Experience (Diener et al., 2010)**:
   - Mengukur frekuensi afek positif (`SPANE-P`) dan afek negatif (`SPANE-N`) untuk menghitung **Affect Balance** (`skor_positif - skor_negatif`).
3. **Circumplex Model of Affect (Russell, 1980)**:
   - Menggabungkan skor psikometrik (`WHO-5` + `SPANE`) dengan analisis teks refleksi siswa untuk mendeteksi emosi dominan (`Bahagia & Antusias`, `Tenang & Seimbang`, `Lelah Emosional / Burnout`, `Cemas & Tertekan`, `Sedih & Kurang Berenergi`, `Frustrasi & Kesal`), faktor pemicu, serta rekomendasi coping/belajar yang sehat.
