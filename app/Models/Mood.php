<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mood extends Model
{
    protected $table = 'moods';
    protected $fillable = [
        'nama_mood',
        'emoji',
        'valence',
        'arousal',
        'warna_badge',
        'deskripsi_emosi',
    ];

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function asesmenWellbeing()
    {
        return $this->hasMany(AsesmenWellbeing::class, 'mood_id');
    }
}
