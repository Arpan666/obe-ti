<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $guarded = [];

    public function peserta() { return $this->hasMany(PesertaKuliah::class); }
    public function hasilCpl() { return $this->hasMany(HasilCpl::class); }
}
