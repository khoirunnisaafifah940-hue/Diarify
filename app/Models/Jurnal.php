<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $table = 'jurnal';
    protected $fillable = [
        'user_id',
        'mood_id',
        'asesmen_id',
        'judul',
        'isi',
        'deteksi_emosi_ai',
        'tanggal',
    ];

    protected $casts = [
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

    public function asesmen()
    {
        return $this->belongsTo(AsesmenWellbeing::class, 'asesmen_id');
    }
}
