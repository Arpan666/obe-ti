<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPerubahan extends Model
{
    protected $table = 'riwayat_perubahan';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['waktu' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
}
