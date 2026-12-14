<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    protected $table = 'tahun_akademik';
    protected $guarded = [];
    protected $casts = ['aktif' => 'boolean'];

    public function kelas() { return $this->hasMany(KelasKuliah::class); }

    public function getLabelAttribute(): string
    {
        return $this->kode.' '.$this->semester;
    }
}
