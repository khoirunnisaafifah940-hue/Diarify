<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasSekolah extends Model
{
    protected $table = 'tugas_sekolah';

    protected $fillable = [
        'guru_id',
        'judul_tugas',
        'mata_pelajaran',
        'deskripsi',
        'deadline',
        'target_siswa',
        'rincian_sub_tugas',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'rincian_sub_tugas' => 'array',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function tugasSiswa()
    {
        return $this->hasMany(Tugas::class, 'tugas_sekolah_id');
    }
}
