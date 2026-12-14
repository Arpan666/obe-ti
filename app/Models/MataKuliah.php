<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';
    protected $guarded = [];

    public function cpl()
    {
        return $this->belongsToMany(Cpl::class, 'cpl_mata_kuliah', 'mata_kuliah_id', 'cpl_id')->withTimestamps();
    }

    public function cpmk() { return $this->hasMany(Cpmk::class); }
    public function kelas() { return $this->hasMany(KelasKuliah::class); }

    public function getLabelAttribute(): string
    {
        return $this->kode.' — '.$this->nama;
    }
}
