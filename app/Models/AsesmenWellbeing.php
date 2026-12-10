<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsesmenWellbeing extends Model
{
    protected $table = 'asesmen_wellbeing';

    protected $fillable = [
        'user_id',
        'mood_id',
        'skor_who5',
        'skor_positif',
        'skor_negatif',
        'affect_balance',
        'tingkat_wellbeing',
        'emosi_terdeteksi',
        'confidence_ai',
        'refleksi_teks',
        'pemicu_terdeteksi',
        'analisis_ai',
        'rekomendasi_ai',
        'sumber_ai',
        'tanggal',
    ];

    protected $casts = [
        'pemicu_terdeteksi' => 'array',
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mood()
    {
        return $this->belongsTo(Mood::class);
    }

    public function jawaban()
    {
        return $this->hasMany(JawabanAsesmen::class, 'asesmen_id');
    }

    public function jurnal()
    {
        return $this->hasOne(Jurnal::class, 'asesmen_id');
    }
}
