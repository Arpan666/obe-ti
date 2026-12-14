<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomponenAsesmen extends Model
{
    protected $table = 'komponen_asesmen';
    protected $guarded = [];
    protected $casts = ['bobot' => 'float'];

    public function kelas() { return $this->belongsTo(KelasKuliah::class, 'kelas_kuliah_id'); }
    public function cpmk() { return $this->belongsTo(Cpmk::class); }
    public function nilai() { return $this->hasMany(NilaiAsesmen::class, 'komponen_asesmen_id'); }
}
