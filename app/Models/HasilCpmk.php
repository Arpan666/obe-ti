<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilCpmk extends Model
{
    protected $table = 'hasil_cpmk';
    protected $guarded = [];
    protected $casts = ['nilai' => 'float', 'tercapai' => 'boolean'];

    public function peserta() { return $this->belongsTo(PesertaKuliah::class, 'peserta_kuliah_id'); }
    public function cpmk() { return $this->belongsTo(Cpmk::class); }
}
