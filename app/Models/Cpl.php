<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cpl extends Model
{
    protected $table = 'cpl';
    protected $guarded = [];

    public function mataKuliah()
    {
        return $this->belongsToMany(MataKuliah::class, 'cpl_mata_kuliah', 'cpl_id', 'mata_kuliah_id')->withTimestamps();
    }

    public function cpmkMap() { return $this->hasMany(CpmkCpl::class, 'cpl_id'); }
    public function hasil() { return $this->hasMany(HasilCpl::class); }
}
