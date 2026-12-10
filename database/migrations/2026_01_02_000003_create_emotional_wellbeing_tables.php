<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertanyaan_asesmen', function (Blueprint $table) {
            $table->id();
            $table->string('kode_item', 30)->unique();
            $table->enum('instrumen', ['WHO-5', 'SPANE-P', 'SPANE-N']);
            $table->string('dimensi', 80);
            $table->text('pertanyaan');
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('asesmen_wellbeing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mood_id')->nullable()->constrained('moods')->nullOnDelete();
            $table->unsignedTinyInteger('skor_who5');
            $table->unsignedTinyInteger('skor_positif');
            $table->unsignedTinyInteger('skor_negatif');
            $table->smallInteger('affect_balance');
            $table->enum('tingkat_wellbeing', ['Sejahtera', 'Seimbang', 'Perlu Perhatian', 'Rentan']);
            $table->string('emosi_terdeteksi', 100);
            $table->unsignedTinyInteger('confidence_ai')->default(85);
            $table->text('refleksi_teks')->nullable();
            $table->json('pemicu_terdeteksi')->nullable();
            $table->text('analisis_ai');
            $table->text('rekomendasi_ai');
            $table->string('sumber_ai', 60)->default('Sistem Asesmen Diarify');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('jawaban_asesmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asesmen_id')->constrained('asesmen_wellbeing')->onDelete('cascade');
            $table->foreignId('pertanyaan_id')->constrained('pertanyaan_asesmen')->onDelete('cascade');
            $table->unsignedTinyInteger('skor');
            $table->timestamps();
        });

        Schema::table('jurnal', function (Blueprint $table) {
            $table->foreignId('asesmen_id')
                ->nullable()
                ->after('mood_id')
                ->constrained('asesmen_wellbeing')
                ->nullOnDelete();
            $table->string('deteksi_emosi_ai', 100)
                ->nullable()
                ->after('isi');
        });
    }

    public function down(): void
    {
        Schema::table('jurnal', function (Blueprint $table) {
            $table->dropConstrainedForeignId('asesmen_id');
            $table->dropColumn('deteksi_emosi_ai');
        });

        Schema::dropIfExists('jawaban_asesmen');
        Schema::dropIfExists('asesmen_wellbeing');
        Schema::dropIfExists('pertanyaan_asesmen');
    }
};
