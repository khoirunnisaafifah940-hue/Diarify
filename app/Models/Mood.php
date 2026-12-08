<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mood extends Model
{
    protected $table = 'moods';
    protected $fillable = ['nama_mood', 'emoji'];

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }
}
