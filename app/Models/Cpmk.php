<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cpmk extends Model
{
    protected $table = 'cpmk';
    protected $guarded = [];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class); }
    public function cplMap() { return $this->hasMany(CpmkCpl::class, 'cpmk_id'); }
    public function komponen() { return $this->hasMany(KomponenAsesmen::class); }
}
