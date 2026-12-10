<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('moods', function (Blueprint $table) {
            $table->enum('valence', ['positif', 'netral', 'negatif'])->default('netral')->after('emoji');
            $table->enum('arousal', ['rendah', 'sedang', 'tinggi'])->default('sedang')->after('valence');
            $table->string('warna_badge', 20)->default('#7A1C1C')->after('arousal');
            $table->string('deskripsi_emosi')->nullable()->after('warna_badge');
        });
    }

    public function down(): void
    {
        Schema::table('moods', function (Blueprint $table) {
            $table->dropColumn(['valence', 'arousal', 'warna_badge', 'deskripsi_emosi']);
        });
    }
};
