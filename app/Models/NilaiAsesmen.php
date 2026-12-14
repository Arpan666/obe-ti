<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiAsesmen extends Model
{
    protected $table = 'nilai_asesmen';
    protected $guarded = [];
    protected $casts = ['nilai' => 'float'];

    public function peserta() { return $this->belongsTo(PesertaKuliah::class, 'peserta_kuliah_id'); }
    public function komponen() { return $this->belongsTo(KomponenAsesmen::class, 'komponen_asesmen_id'); }
}
