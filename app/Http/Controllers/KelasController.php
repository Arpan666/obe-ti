<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\PesertaKuliah;
use App\Support\Audit;
use Illuminate\Http\Request;

/** UC-04 (penugasan dosen) dan UC-08 (peserta kuliah). */
class KelasController extends Controller
{
    public function show(KelasKuliah $kelas)
    {
        $kelas->load(['mataKuliah', 'tahunAkademik', 'dosen']);
        $peserta = $kelas->peserta()->with('mahasiswa')->get()->sortBy('mahasiswa.nim')->values();
        $dosenTersedia = Dosen::orderBy('nama')->get()->reject(fn ($d) => $kelas->dosen->contains('id', $d->id));
        $angkatan = Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('kelas.show', compact('kelas', 'peserta', 'dosenTersedia', 'angkatan'));
    }

    public function tambahDosen(Request $request, KelasKuliah $kelas)
    {
        $request->validate(['dosen_id' => ['required', 'exists:dosen,id']]);
        $kelas->dosen()->syncWithoutDetaching([$request->dosen_id]);
        Audit::catat('dosen_mengajar', $kelas->id, null, ['dosen_id' => (int) $request->dosen_id]);

        return back()->with('sukses', 'Dosen ditugaskan.');
    }

    public function hapusDosen(KelasKuliah $kelas, Dosen $dosen)
    {
        $kelas->dosen()->detach($dosen->id);
        Audit::catat('dosen_mengajar', $kelas->id, ['dosen_id' => $dosen->id], null);

        return back()->with('sukses', 'Penugasan dosen dihapus.');
    }

    public function tambahPeserta(Request $request, KelasKuliah $kelas)
    {
        $request->validate(['nim' => ['nullable', 'string'], 'angkatan' => ['nullable', 'integer']]);

        $ids = collect();
        $tidakAda = [];
        foreach (preg_split('/[\s,;]+/', trim((string) $request->nim), -1, PREG_SPLIT_NO_EMPTY) as $nim) {
            $m = Mahasiswa::where('nim', $nim)->first();
            $m ? $ids->push($m->id) : $tidakAda[] = $nim;
        }
        if ($request->filled('angkatan')) {
            $ids = $ids->merge(Mahasiswa::where('angkatan', $request->angkatan)->pluck('id'));
        }

        $sudah = $kelas->peserta()->pluck('mahasiswa_id');
        $baru = $ids->unique()->diff($sudah);
        foreach ($baru as $mid) {
            PesertaKuliah::create(['kelas_kuliah_id' => $kelas->id, 'mahasiswa_id' => $mid]);
        }
        Audit::catat('peserta_kuliah', $kelas->id, null, ['ditambah' => $baru->count()]);

        $pesan = $baru->count().' peserta ditambahkan.'.($tidakAda ? ' NIM tidak ditemukan: '.implode(', ', $tidakAda).'.' : '');

        return back()->with($tidakAda ? 'galat' : 'sukses', $pesan);
    }

    public function hapusPeserta(KelasKuliah $kelas, PesertaKuliah $peserta)
    {
        abort_unless($peserta->kelas_kuliah_id === $kelas->id, 404);
        $mid = $peserta->mahasiswa_id;
        $peserta->delete();
        Audit::catat('peserta_kuliah', $kelas->id, ['mahasiswa_id' => $mid], null);
        \App\Services\Penilaian::hitungCplMahasiswa([$mid]);

        return back()->with('sukses', 'Peserta dikeluarkan dari kelas beserta nilainya.');
    }
}
