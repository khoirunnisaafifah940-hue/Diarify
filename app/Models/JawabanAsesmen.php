<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanAsesmen extends Model
{
    protected $table = 'jawaban_asesmen';

    protected $fillable = [
        'asesmen_id',
        'pertanyaan_id',
        'skor',
    ];

    public function asesmen()
    {
        return $this->belongsTo(AsesmenWellbeing::class, 'asesmen_id');
    }

    public function pertanyaan()
    {
        return $this->belongsTo(PertanyaanAsesmen::class, 'pertanyaan_id');
    }
}
