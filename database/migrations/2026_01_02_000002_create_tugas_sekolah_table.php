<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_sekolah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->string('judul_tugas');
            $table->string('mata_pelajaran', 100);
            $table->text('deskripsi')->nullable();
            $table->dateTime('deadline');
            $table->enum('target_siswa', ['semua', 'tertentu'])->default('semua');
            $table->json('rincian_sub_tugas')->nullable();
            $table->timestamps();
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->foreignId('tugas_sekolah_id')
                ->nullable()
                ->after('kategori_id')
                ->constrained('tugas_sekolah')
                ->onDelete('cascade');
            $table->enum('sumber_tugas', ['guru', 'pribadi'])
                ->default('pribadi')
                ->after('tugas_sekolah_id');
            $table->string('mata_pelajaran', 100)
                ->nullable()
                ->after('sumber_tugas');
            $table->text('catatan_siswa')
                ->nullable()
                ->after('status');
            $table->timestamp('completed_at')
                ->nullable()
                ->after('catatan_siswa');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_after_insert_tugas');
            DB::unprepared('
                CREATE TRIGGER trg_after_insert_tugas
                AFTER INSERT ON tugas
                FOR EACH ROW
                BEGIN
                    INSERT INTO notifikasi (user_id, tugas_id, judul_notif, pesan, is_read, created_at, updated_at)
                    VALUES (
                        NEW.user_id,
                        NEW.id,
                        CONCAT(IF(NEW.sumber_tugas = "guru", "Tugas Sekolah: ", "Tugas Baru: "), NEW.judul_tugas),
                        CONCAT("Jangan lupa kerjakan sebelum ", DATE_FORMAT(NEW.deadline, "%d %M %Y %H:%i")),
                        0,
                        NOW(),
                        NOW()
                    );
                END
            ');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_after_insert_tugas');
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
        }

        Schema::table('tugas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tugas_sekolah_id');
            $table->dropColumn(['sumber_tugas', 'mata_pelajaran', 'catatan_siswa', 'completed_at']);
        });

        Schema::dropIfExists('tugas_sekolah');
    }
};
