<?php

namespace App\Http\Controllers;

use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Services\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** UC-18 */
    public function index(Request $request)
    {
        $angkatan = $request->filled('angkatan') ? (int) $request->angkatan : null;
        $daftarAngkatan = Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan');
        $stat = Penilaian::statistikCpl($angkatan);
        $cpl = Cpl::orderBy('kode')->get()->map(function ($c) use ($stat) {
            $c->stat = $stat->get($c->id);

            return $c;
        });
        $target = Penilaian::param('target_mahasiswa_cpl');
        $perhatian = $cpl->filter(fn ($c) => $c->stat && $c->stat->persen < $target);

        $kelasSaya = collect();
        if ($request->user()->isDosen()) {
            $kelasSaya = KelasKuliah::with(['mataKuliah', 'tahunAkademik'])->withCount('peserta')
                ->whereIn('id', $request->user()->kelasDiampuIds())->orderByDesc('id')->get();
        }

        return view('dashboard', [
            'jumlah' => ['CPL' => Cpl::count(), 'Mata kuliah' => MataKuliah::count(), 'Mahasiswa' => Mahasiswa::count(), 'CPMK' => Cpmk::count()],
            'cpl' => $cpl, 'target' => $target, 'perhatian' => $perhatian,
            'angkatan' => $angkatan, 'daftarAngkatan' => $daftarAngkatan, 'kelasSaya' => $kelasSaya,
        ]);
    }
}
