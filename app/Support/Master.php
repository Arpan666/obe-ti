<?php

namespace App\Support;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Role;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Validation\Rule;

/** Definisi halaman Data Master (CRUD generik) khusus Admin Prodi. */
class Master
{
    public static function get(string $slug): ?array
    {
        return self::semua()[$slug] ?? null;
    }

    public static function semua(): array
    {
        return [
            'pengguna' => [
                'judul' => 'Pengguna & Dosen',
                'model' => User::class,
                'with' => ['role', 'dosen'],
                'urut' => 'nama',
                'cari' => ['nama', 'email'],
                'kolom' => [['nama', 'Nama'], ['email', 'Email'], ['role.nama', 'Peran'], ['dosen.nidn', 'NIDN'], ['aktif', 'Aktif', 'bool']],
                'field' => [
                    ['nama', 'Nama lengkap', 'text', fn ($id, $r) => ['required', 'string', 'max:100']],
                    ['email', 'Email (untuk login)', 'email', fn ($id, $r) => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($id)]],
                    ['role_id', 'Peran', 'select', fn ($id, $r) => ['required', 'exists:roles,id'], fn () => Role::orderBy('id')->pluck('nama', 'id')->all()],
                    ['nidn', 'NIDN (khusus dosen)', 'text', fn ($id, $r) => ['nullable', 'string', 'max:30', Rule::unique('dosen', 'nidn')->ignore(Dosen::where('user_id', $id)->value('id'))], null, true],
                    ['password', 'Kata sandi (kosongkan bila tidak diubah)', 'password', fn ($id, $r) => $id ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6']],
                    ['aktif', 'Akun aktif', 'checkbox', fn ($id, $r) => ['boolean']],
                ],
            ],
            'tahun-akademik' => [
                'judul' => 'Tahun Akademik',
                'model' => TahunAkademik::class,
                'urut' => 'kode',
                'urut_desc' => true,
                'cari' => ['kode'],
                'kolom' => [['kode', 'Tahun akademik'], ['semester', 'Semester'], ['aktif', 'Aktif', 'bool']],
                'field' => [
                    ['kode', 'Tahun akademik (contoh 2026/2027)', 'text', fn ($id, $r) => ['required', 'string', 'max:20', Rule::unique('tahun_akademik', 'kode')->where('semester', $r->semester)->ignore($id)]],
                    ['semester', 'Semester', 'select', fn ($id, $r) => ['required', 'in:Ganjil,Genap'], fn () => ['Ganjil' => 'Ganjil', 'Genap' => 'Genap']],
                    ['aktif', 'Periode aktif', 'checkbox', fn ($id, $r) => ['boolean']],
                ],
            ],
            'kelas' => [
                'judul' => 'Kelas Kuliah',
                'model' => KelasKuliah::class,
                'with' => ['mataKuliah', 'tahunAkademik', 'dosen'],
                'urut' => 'id',
                'urut_desc' => true,
                'cari' => [],
                'kolom' => [['mataKuliah.nama', 'Mata kuliah'], ['nama_kelas', 'Kelas'], ['tahunAkademik.label', 'Periode'], ['dosen_nama', 'Dosen pengampu']],
                'extra' => 'kelas.show',
                'field' => [
                    ['mata_kuliah_id', 'Mata kuliah', 'select', fn ($id, $r) => ['required', 'exists:mata_kuliah,id'], fn () => MataKuliah::orderBy('kode')->get()->mapWithKeys(fn ($m) => [$m->id => $m->label])->all()],
                    ['tahun_akademik_id', 'Tahun akademik', 'select', fn ($id, $r) => ['required', 'exists:tahun_akademik,id'], fn () => TahunAkademik::orderByDesc('kode')->get()->mapWithKeys(fn ($t) => [$t->id => $t->label])->all()],
                    ['nama_kelas', 'Nama kelas (contoh A)', 'text', fn ($id, $r) => ['required', 'string', 'max:20', Rule::unique('kelas_kuliah', 'nama_kelas')->where('mata_kuliah_id', $r->mata_kuliah_id)->where('tahun_akademik_id', $r->tahun_akademik_id)->ignore($id)]],
                ],
            ],
            'cpl' => [
                'judul' => 'CPL (Capaian Pembelajaran Lulusan)',
                'model' => \App\Models\Cpl::class,
                'urut' => 'kode',
                'cari' => ['kode', 'deskripsi'],
                'kolom' => [['kode', 'Kode'], ['deskripsi', 'Deskripsi'], ['kurikulum', 'Kurikulum']],
                'field' => [
                    ['kode', 'Kode (contoh CPL-01)', 'text', fn ($id, $r) => ['required', 'string', 'max:20', Rule::unique('cpl', 'kode')->ignore($id)]],
                    ['deskripsi', 'Deskripsi', 'textarea', fn ($id, $r) => ['required', 'string']],
                    ['kurikulum', 'Kurikulum', 'text', fn ($id, $r) => ['required', 'string', 'max:30']],
                ],
            ],
            'mata-kuliah' => [
                'judul' => 'Mata Kuliah',
                'model' => MataKuliah::class,
                'urut' => 'kode',
                'cari' => ['kode', 'nama'],
                'kolom' => [['kode', 'Kode'], ['nama', 'Nama'], ['sks', 'SKS'], ['semester', 'Smt'], ['kurikulum', 'Kurikulum']],
                'field' => [
                    ['kode', 'Kode', 'text', fn ($id, $r) => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode')->ignore($id)]],
                    ['nama', 'Nama mata kuliah', 'text', fn ($id, $r) => ['required', 'string', 'max:150']],
                    ['sks', 'SKS', 'number', fn ($id, $r) => ['required', 'integer', 'between:1,12']],
                    ['semester', 'Semester', 'number', fn ($id, $r) => ['required', 'integer', 'between:1,14']],
                    ['kurikulum', 'Kurikulum', 'text', fn ($id, $r) => ['required', 'string', 'max:30']],
                ],
            ],
            'mahasiswa' => [
                'judul' => 'Mahasiswa',
                'model' => Mahasiswa::class,
                'urut' => 'nim',
                'cari' => ['nim', 'nama'],
                'kolom' => [['nim', 'NIM'], ['nama', 'Nama'], ['angkatan', 'Angkatan']],
                'import' => true,
                'field' => [
                    ['nim', 'NIM', 'text', fn ($id, $r) => ['required', 'string', 'max:30', Rule::unique('mahasiswa', 'nim')->ignore($id)]],
                    ['nama', 'Nama', 'text', fn ($id, $r) => ['required', 'string', 'max:100']],
                    ['angkatan', 'Angkatan', 'number', fn ($id, $r) => ['required', 'integer', 'between:2000,2100']],
                ],
            ],
        ];
    }
}
