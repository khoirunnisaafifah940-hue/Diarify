<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('
            CREATE TRIGGER trg_after_insert_tugas
            AFTER INSERT ON tugas
            FOR EACH ROW
            BEGIN
                INSERT INTO notifikasi (user_id, tugas_id, judul_notif, pesan, is_read, created_at, updated_at)
                VALUES (
                    NEW.user_id,
                    NEW.id,
                    CONCAT("Tugas Baru: ", NEW.judul_tugas),
                    CONCAT("Jangan lupa kerjakan sebelum ", DATE_FORMAT(NEW.deadline, "%d %M %Y %H:%i")),
                    0,
                    NOW(),
                    NOW()
                );
            END
        ');

        DB::unprepared('
            CREATE TRIGGER trg_after_insert_acara
            AFTER INSERT ON acara
            FOR EACH ROW
            BEGIN
                INSERT INTO notifikasi (user_id, acara_id, judul_notif, pesan, is_read, created_at, updated_at)
                VALUES (
                    NEW.user_id,
                    NEW.id,
                    CONCAT("Agenda Baru: ", NEW.nama_acara),
                    CONCAT("Jadwal dimulai pada ", DATE_FORMAT(NEW.waktu_mulai, "%d %M %Y %H:%i")),
                    0,
                    NOW(),
                    NOW()
                );
            END
        ');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_insert_tugas');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_insert_acara');
    }
};
