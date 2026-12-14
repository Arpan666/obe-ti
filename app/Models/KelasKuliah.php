<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasKuliah extends Model
{
    protected $table = 'kelas_kuliah';
    protected $guarded = [];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function tahunAkademik() { return $this->belongsTo(TahunAkademik::class); }

    public function dosen()
    {
        return $this->belongsToMany(Dosen::class, 'dosen_mengajar', 'kelas_kuliah_id', 'dosen_id')->withTimestamps();
    }

    public function peserta() { return $this->hasMany(PesertaKuliah::class); }
    public function komponen() { return $this->hasMany(KomponenAsesmen::class); }

    public function getDosenNamaAttribute(): string
    {
        return $this->dosen->pluck('nama')->join(', ') ?: '-';
    }

    public function getLabelAttribute(): string
    {
        return ($this->mataKuliah->nama ?? '?').' — '.$this->nama_kelas.' ('.($this->tahunAkademik->label ?? '?').')';
    }
}
