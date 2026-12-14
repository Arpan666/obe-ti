<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CpmkCpl extends Model
{
    protected $table = 'cpmk_cpl';
    protected $guarded = [];
    protected $casts = ['bobot' => 'float'];

    public function cpmk() { return $this->belongsTo(Cpmk::class); }
    public function cpl() { return $this->belongsTo(Cpl::class); }
}
