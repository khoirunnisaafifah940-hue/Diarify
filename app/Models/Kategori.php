<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = ['user_id', 'nama_kategori', 'warna_label'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function acara()
    {
        return $this->hasMany(Acara::class);
    }
}
