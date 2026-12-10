<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PertanyaanAsesmen extends Model
{
    protected $table = 'pertanyaan_asesmen';

    protected $fillable = [
        'kode_item',
        'instrumen',
        'dimensi',
        'pertanyaan',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function jawaban()
    {
        return $this->hasMany(JawabanAsesmen::class, 'pertanyaan_id');
    }
}
