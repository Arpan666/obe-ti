<?php

namespace App\Http\Controllers;

use App\Models\Cpl;
use App\Models\HasilCpl;
use App\Models\HasilCpmk;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use App\Services\Penilaian;
use Illuminate\Http\Request;

class HasilController extends Controller
{
    /** Data bersama untuk halaman dan PDF hasil CPMK satu kelas. */
    public static function dataKelas(KelasKuliah $kelas): array
    {
        $kelas->load(['mataKuliah', 'tahunAkademik', 'dosen']);
        $cpmk = $kelas->mataKuliah->cpmk()->whereIn('id', $kelas->komponen()->pluck('cpmk_id'))->orderBy('kode')->get();
        $stat = Penilaian::statistikCpmkKelas($kelas);
        $peserta = $kelas->peserta()->with(['mahasiswa', 'hasilCpmk'])->get()->sortBy('mahasiswa.nim')->values();

        return compact('kelas', 'cpmk', 'stat', 'peserta') + ['targetCpmk' => Penilaian::param('target_cpmk'), 'targetMhs' => Penilaian::param('target_mahasiswa_cpl')];
    }

    /** UC-19 */
    public function cpmk(Request $request)
    {
        $ta = TahunAkademik::orderByDesc('kode')->orderByDesc('semester')->get();
        $taId = $request->filled('ta') ? (int) $request->ta : ($ta->firstWhere('aktif', true)->id ?? $ta->first()->id ?? null);
        $daftar = KelasKuliah::with('mataKuliah')->where('tahun_akademik_id', $taId)->get()->sortBy('mataKuliah.nama')->values();
        $data = [];
        if ($request->filled('kelas') && $kelas = $daftar->firstWhere('id', (int) $request->kelas)) {
            $data = self::dataKelas($kelas);
        }

        return view('hasil.cpmk', ['ta' => $ta, 'taId' => $taId, 'daftar' => $daftar] + $data);
    }

    /** UC-20 per prodi / angkatan */
    public static function dataCpl(?int $angkatan): array
    {
        $stat = Penilaian::statistikCpl($angkatan);
        $cpl = Cpl::orderBy('kode')->get()->map(function ($c) use ($stat) {
            $c->stat = $stat->get($c->id);

            return $c;
        });

        return ['cpl' => $cpl, 'angkatan' => $angkatan, 'targetMhs' => Penilaian::param('target_mahasiswa_cpl'), 'targetCpl' => Penilaian::param('target_cpl')];
    }

    public function cpl(Request $request)
    {
        $angkatan = $request->filled('angkatan') ? (int) $request->angkatan : null;

        return view('hasil.cpl', self::dataCpl($angkatan) + ['daftarAngkatan' => Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan')]);
    }

    public function cplDetail(Request $request, Cpl $cpl)
    {
        $angkatan = $request->filled('angkatan') ? (int) $request->angkatan : null;
        $hasil = HasilCpl::with('mahasiswa')->where('cpl_id', $cpl->id)
            ->whereHas('mahasiswa', fn ($q) => $angkatan ? $q->where('angkatan', $angkatan) : $q)
            ->get()->sortBy('mahasiswa.nim')->values();
        $pembentuk = $cpl->cpmkMap()->with('cpmk.mataKuliah')->where('bobot', '>', 0)->get();

        return view('hasil.cpl_detail', [
            'cpl' => $cpl, 'hasil' => $hasil, 'pembentuk' => $pembentuk, 'angkatan' => $angkatan,
            'daftarAngkatan' => Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan'),
            'targetCpl' => Penilaian::param('target_cpl'),
        ]);
    }

    /** Capaian CPL satu mahasiswa beserta CPMK dan mata kuliah pembentuknya. */
    public function mahasiswa(Mahasiswa $mahasiswa)
    {
        $terbaru = Penilaian::hasilCpmkTerbaru($mahasiswa->id);
        $hasil = HasilCpl::where('mahasiswa_id', $mahasiswa->id)->get()->keyBy('cpl_id');
        $cpl = Cpl::with('cpmkMap.cpmk.mataKuliah')->orderBy('kode')->get()->map(function ($c) use ($hasil, $terbaru) {
            $c->hasilMhs = $hasil->get($c->id);
            $c->pembentuk = $c->cpmkMap->where('bobot', '>', 0)->map(function ($m) use ($terbaru) {
                $m->hasilCpmk = $terbaru->get($m->cpmk_id);

                return $m;
            });

            return $c;
        });

        return view('hasil.mahasiswa', ['mahasiswa' => $mahasiswa, 'cpl' => $cpl, 'targetCpl' => Penilaian::param('target_cpl')]);
    }
}
