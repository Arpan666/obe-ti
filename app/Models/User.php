<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'aktif' => 'boolean'];
    }

    public function role() { return $this->belongsTo(Role::class); }
    public function dosen() { return $this->hasOne(Dosen::class); }

    public function peran(): string { return $this->role->nama ?? ''; }
    public function isAdmin(): bool { return $this->peran() === 'admin_prodi'; }
    public function isDosen(): bool { return $this->peran() === 'dosen'; }
    public function isKaprodi(): bool { return $this->peran() === 'kaprodi'; }

    public function namaPeran(): string
    {
        return ['admin_prodi' => 'Admin Prodi', 'dosen' => 'Dosen', 'kaprodi' => 'Kaprodi'][$this->peran()] ?? '-';
    }

    /** ID kelas kuliah yang diampu (khusus dosen). */
    public function kelasDiampuIds(): array
    {
        return $this->dosen ? $this->dosen->kelas()->pluck('kelas_kuliah.id')->all() : [];
    }

    /** ID mata kuliah yang diampu lewat kelas (khusus dosen). */
    public function mataKuliahDiampuIds(): array
    {
        if (! $this->dosen) {
            return [];
        }

        return KelasKuliah::whereIn('id', $this->kelasDiampuIds())->pluck('mata_kuliah_id')->unique()->values()->all();
    }
}
