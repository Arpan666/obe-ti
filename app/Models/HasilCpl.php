<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilCpl extends Model
{
    protected $table = 'hasil_cpl';
    protected $guarded = [];
    protected $casts = ['nilai' => 'float', 'tercapai' => 'boolean', 'bobot_terisi' => 'float'];

    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function cpl() { return $this->belongsTo(Cpl::class); }
}
