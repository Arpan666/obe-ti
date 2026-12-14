<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $guarded = [];

    public function user() { return $this->belongsTo(User::class); }

    public function kelas()
    {
        return $this->belongsToMany(KelasKuliah::class, 'dosen_mengajar', 'dosen_id', 'kelas_kuliah_id')->withTimestamps();
    }
}
