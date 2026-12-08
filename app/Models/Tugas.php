<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $fillable = ['user_id', 'kategori_id', 'judul_tugas', 'deskripsi', 'deadline', 'status'];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function subTugas()
    {
        return $this->hasMany(SubTugas::class, 'tugas_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'tugas_id');
    }
}
