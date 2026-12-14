<?php

namespace App\Http\Controllers;

use App\Models\Cpmk;
use App\Models\KelasKuliah;
use App\Models\KomponenAsesmen;
use App\Models\NilaiAsesmen;
use App\Models\TahunAkademik;
use App\Services\Penilaian;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{
    /** Daftar kelas: dosen hanya kelas yang diampu. */
    public function index(Request $request)
    {
        $ta = TahunAkademik::orderByDesc('kode')->orderByDesc('semester')->get();
        $taId = $request->filled('ta') ? (int) $request->ta : ($ta->firstWhere('aktif', true)->id ?? $ta->first()->id ?? null);
        $q = KelasKuliah::with(['mataKuliah', 'tahunAkademik', 'dosen'])->withCount('peserta')->where('tahun_akademik_id', $taId);
        if ($request->user()->isDosen()) {
            $q->whereIn('id', $request->user()->kelasDiampuIds());
        }
        $kelas = $q->get()->sortBy('mataKuliah.nama')->values();

        return view('nilai.index', compact('ta', 'taId', 'kelas'));
    }

    private function wajibDosenPengampu(Request $request, KelasKuliah $kelas): void
    {
        abort_unless($request->user()->isDosen() && in_array($kelas->id, $request->user()->kelasDiampuIds(), true), 403, 'Hanya dosen pengampu kelas ini yang boleh mengubah.');
    }

    private function bolehUbah(Request $request, KelasKuliah $kelas): bool
    {
        return $request->user()->isDosen() && in_array($kelas->id, $request->user()->kelasDiampuIds(), true);
    }

    /** Dosen hanya boleh membuka kelas miliknya; peran lain hanya lihat. */
    private function cekAkses(Request $request, KelasKuliah $kelas): void
    {
        if ($request->user()->isDosen()) {
            $this->wajibDosenPengampu($request, $kelas);
        }
    }

    /** UC-12 Komponen dan bobot asesmen */
    public function komponen(Request $request, KelasKuliah $kelas)
    {
        $this->cekAkses($request, $kelas);
        $kelas->load(['mataKuliah', 'tahunAkademik', 'dosen']);
        $cpmk = $kelas->mataKuliah->cpmk()->orderBy('kode')->get();
        $komponen = $kelas->komponen()->orderBy('id')->get()->groupBy('cpmk_id');
        $boleh = $this->bolehUbah($request, $kelas);

        return view('nilai.komponen', compact('kelas', 'cpmk', 'komponen', 'boleh'));
    }

    public function tambahKomponen(Request $request, KelasKuliah $kelas)
    {
        $this->wajibDosenPengampu($request, $kelas);
        $data = $request->validate([
            'cpmk_id' => ['required', 'exists:cpmk,id'],
            'nama' => ['required', 'string', 'max:60'],
            'bobot' => ['required', 'numeric', 'between:0.01,100'],
        ]);
        abort_unless(Cpmk::where('id', $data['cpmk_id'])->where('mata_kuliah_id', $kelas->mata_kuliah_id)->exists(), 422);
        $sudah = $kelas->komponen()->where('cpmk_id', $data['cpmk_id'])->sum('bobot');
        if ($sudah + $data['bobot'] > 100.01) {
            return back()->withInput()->with('galat', 'Total bobot komponen untuk CPMK ini akan melebihi 100%.');
        }
        $k = $kelas->komponen()->create($data);
        Audit::catat('komponen_asesmen', $k->id, null, $data);

        return $this->selesaiKomponen($kelas, 'Komponen ditambahkan.');
    }

    public function ubahKomponen(Request $request, KelasKuliah $kelas, KomponenAsesmen $komponen)
    {
        $this->wajibDosenPengampu($request, $kelas);
        abort_unless($komponen->kelas_kuliah_id === $kelas->id, 404);
        $data = $request->validate(['nama' => ['required', 'string', 'max:60'], 'bobot' => ['required', 'numeric', 'between:0.01,100']]);
        $lain = $kelas->komponen()->where('cpmk_id', $komponen->cpmk_id)->where('id', '!=', $komponen->id)->sum('bobot');
        if ($lain + $data['bobot'] > 100.01) {
            return back()->withInput()->with('galat', 'Total bobot komponen untuk CPMK ini akan melebihi 100%.');
        }
        Audit::catat('komponen_asesmen', $komponen->id, $komponen->only(['nama', 'bobot']), $data);
        $komponen->update($data);

        return $this->selesaiKomponen($kelas, 'Komponen diperbarui.');
    }

    public function hapusKomponen(Request $request, KelasKuliah $kelas, KomponenAsesmen $komponen)
    {
        $this->wajibDosenPengampu($request, $kelas);
        abort_unless($komponen->kelas_kuliah_id === $kelas->id, 404);
        Audit::catat('komponen_asesmen', $komponen->id, $komponen->only(['nama', 'bobot']), null);
        $komponen->delete();

        return $this->selesaiKomponen($kelas, 'Komponen dihapus.');
    }

    private function selesaiKomponen(KelasKuliah $kelas, string $pesan)
    {
        $peringatan = Penilaian::hitungKelas($kelas);

        return back()->with('sukses', $pesan)->with('peringatan', $peringatan);
    }

    /** UC-13 Input nilai */
    public function input(Request $request, KelasKuliah $kelas)
    {
        $this->cekAkses($request, $kelas);
        $kelas->load(['mataKuliah', 'tahunAkademik', 'dosen']);
        $komponen = $kelas->komponen()->with('cpmk')->get()->sortBy([['cpmk.kode', 'asc'], ['id', 'asc']])->values();
        $peserta = $kelas->peserta()->with('mahasiswa')->get()->sortBy('mahasiswa.nim')->values();
        $nilai = NilaiAsesmen::whereIn('peserta_kuliah_id', $peserta->pluck('id'))->get()
            ->mapWithKeys(fn ($n) => [$n->peserta_kuliah_id.'-'.$n->komponen_asesmen_id => $n->nilai]);
        $hasil = \App\Models\HasilCpmk::whereIn('peserta_kuliah_id', $peserta->pluck('id'))->get()
            ->mapWithKeys(fn ($h) => [$h->peserta_kuliah_id.'-'.$h->cpmk_id => $h->nilai]);
        $boleh = $this->bolehUbah($request, $kelas);

        return view('nilai.input', compact('kelas', 'komponen', 'peserta', 'nilai', 'hasil', 'boleh'));
    }

    /** UC-14 validasi rentang 0-100, lalu UC-15/16 hitung otomatis. */
    public function simpan(Request $request, KelasKuliah $kelas)
    {
        $this->wajibDosenPengampu($request, $kelas);
        $v = Validator::make($request->all(), ['nilai' => ['nullable', 'array'], 'nilai.*.*' => ['nullable', 'numeric', 'between:0,100']], [
            'nilai.*.*.numeric' => 'Nilai harus berupa angka.',
            'nilai.*.*.between' => 'Nilai harus 0 sampai 100.',
        ]);
        if ($v->fails()) {
            return back()->withErrors($v)->withInput()->with('galat', 'Ada nilai yang tidak valid. Kolom bermasalah ditandai merah; belum ada nilai yang disimpan.');
        }

        $pesertaIds = $kelas->peserta()->pluck('id')->flip();
        $komponenIds = $kelas->komponen()->pluck('id')->flip();
        $ada = NilaiAsesmen::whereIn('peserta_kuliah_id', $pesertaIds->keys())->get()->keyBy(fn ($n) => $n->peserta_kuliah_id.'-'.$n->komponen_asesmen_id);

        DB::transaction(function () use ($request, $pesertaIds, $komponenIds, $ada) {
            foreach ((array) $request->input('nilai', []) as $pid => $baris) {
                if (! $pesertaIds->has($pid)) {
                    continue;
                }
                foreach ((array) $baris as $kid => $val) {
                    if (! $komponenIds->has($kid)) {
                        continue;
                    }
                    $kosong = $val === null || trim((string) $val) === '';
                    $row = $ada->get($pid.'-'.$kid);
                    $baru = $kosong ? null : round((float) $val, 2);
                    $lama = $row?->nilai;
                    if ($lama === $baru) {
                        continue;
                    }
                    if ($kosong) {
                        $row->delete();
                        Audit::catat('nilai_asesmen', $row->id, ['nilai' => $lama], null);
                    } elseif ($row) {
                        $row->update(['nilai' => $baru]);
                        Audit::catat('nilai_asesmen', $row->id, ['nilai' => $lama], ['nilai' => $baru]);
                    } else {
                        $n = NilaiAsesmen::create(['peserta_kuliah_id' => $pid, 'komponen_asesmen_id' => $kid, 'nilai' => $baru]);
                        Audit::catat('nilai_asesmen', $n->id, null, ['nilai' => $baru]);
                    }
                }
            }
        });

        $peringatan = Penilaian::hitungKelas($kelas);

        return back()->with('sukses', 'Nilai tersimpan, CPMK dan CPL dihitung ulang.')->with('peringatan', $peringatan);
    }
}
