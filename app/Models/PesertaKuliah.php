<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaKuliah extends Model
{
    protected $table = 'peserta_kuliah';
    protected $guarded = [];

    public function kelas() { return $this->belongsTo(KelasKuliah::class, 'kelas_kuliah_id'); }
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function nilai() { return $this->hasMany(NilaiAsesmen::class); }
    public function hasilCpmk() { return $this->hasMany(HasilCpmk::class); }
}
