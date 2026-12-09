<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    protected $table = 'acara';
    protected $fillable = ['user_id', 'kategori_id', 'nama_acara', 'lokasi', 'waktu_mulai', 'waktu_selesai'];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class); //buat nunjukin ini tuh punya siapa
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'acara_id'); //dalam 1 haolaman acara memiliki banyak notifikasi
    }
}
