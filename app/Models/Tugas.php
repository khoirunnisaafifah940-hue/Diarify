<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $fillable = [
        'user_id',
        'kategori_id',
        'tugas_sekolah_id',
        'sumber_tugas',
        'mata_pelajaran',
        'judul_tugas',
        'deskripsi',
        'deadline',
        'status',
        'catatan_siswa',
        'completed_at',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function tugasSekolah()
    {
        return $this->belongsTo(TugasSekolah::class, 'tugas_sekolah_id');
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
