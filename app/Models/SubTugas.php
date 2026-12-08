<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubTugas extends Model
{
    protected $table = 'sub_tugas';
    protected $fillable = ['tugas_id', 'judul_sub', 'is_done'];

    protected $casts = [
        'is_done' => 'boolean',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
