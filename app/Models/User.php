<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function acara()
    {
        return $this->hasMany(Acara::class);
    }

    public function kategori()
    {
        return $this->hasMany(Kategori::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function tugasSekolahDibuat()
    {
        return $this->hasMany(TugasSekolah::class, 'guru_id');
    }

    public function asesmenWellbeing()
    {
        return $this->hasMany(AsesmenWellbeing::class, 'user_id');
    }
}
