<?php

namespace App\Http\Controllers;

use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\CpmkCpl;
use App\Models\MataKuliah;
use App\Services\Penilaian;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PemetaanController extends Controller
{
    /** UC-07 Matriks CPL - Mata Kuliah (Admin) */
    public function cplMk()
    {
        $cpl = Cpl::orderBy('kode')->get();
        $mk = MataKuliah::with('cpl:id')->orderBy('semester')->orderBy('kode')->get();

        return view('pemetaan.cplmk', compact('cpl', 'mk'));
    }

    public function simpanCplMk(Request $request)
    {
        $peta = $request->input('map', []);
        DB::transaction(function () use ($peta) {
            foreach (MataKuliah::all() as $mk) {
                $baru = array_map('intval', $peta[$mk->id] ?? []);
                $lama = $mk->cpl()->pluck('cpl.id')->all();
                $dihapus = array_diff($lama, $baru);
                if ($dihapus) {
                    CpmkCpl::whereIn('cpmk_id', $mk->cpmk()->pluck('id'))->whereIn('cpl_id', $dihapus)->delete();
                }
                if (array_diff($baru, $lama) || $dihapus) {
                    $mk->cpl()->sync(Cpl::whereIn('id', $baru)->pluck('id')->all());
                    Audit::catat('cpl_mata_kuliah', $mk->id, $lama, $baru);
                }
            }
        });
        Penilaian::hitungCplMahasiswa(\App\Models\Mahasiswa::pluck('id')->all());

        return back()->with('sukses', 'Matriks CPL–Mata Kuliah tersimpan.');
    }

    /** Mata kuliah yang boleh dilihat user. */
    private function daftarMk(Request $request)
    {
        $u = $request->user();
        $q = MataKuliah::orderBy('semester')->orderBy('kode');
        if ($u->isDosen()) {
            $q->whereIn('id', $u->mataKuliahDiampuIds());
        }

        return $q->get();
    }

    private function bolehKelola(Request $request, int $mkId): bool
    {
        return $request->user()->isDosen() && in_array($mkId, $request->user()->mataKuliahDiampuIds(), true);
    }

    /** UC-09 + UC-10 CPMK dan pemetaan CPMK - CPL */
    public function cpmk(Request $request)
    {
        $daftarMk = $this->daftarMk($request);
        $mk = $request->filled('mk') ? $daftarMk->firstWhere('id', (int) $request->mk) : null;
        $cpmk = collect();
        $cplMk = collect();
        if ($mk) {
            $cpmk = $mk->cpmk()->with('cplMap.cpl')->orderBy('kode')->get();
            $cplMk = $mk->cpl()->orderBy('kode')->get();
        }
        $boleh = $mk && $this->bolehKelola($request, $mk->id);

        return view('pemetaan.cpmk', compact('daftarMk', 'mk', 'cpmk', 'cplMk', 'boleh'));
    }

    public function simpanCpmk(Request $request)
    {
        $mkId = (int) $request->mata_kuliah_id;
        abort_unless($this->bolehKelola($request, $mkId), 403);
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('cpmk', 'kode')->where('mata_kuliah_id', $mkId)],
            'deskripsi' => ['required', 'string'],
        ]);
        $c = Cpmk::create($data + ['mata_kuliah_id' => $mkId]);
        Audit::catat('cpmk', $c->id, null, $data);

        return back()->with('sukses', 'CPMK ditambahkan.');
    }

    public function ubahCpmk(Request $request, Cpmk $cpmk)
    {
        abort_unless($this->bolehKelola($request, $cpmk->mata_kuliah_id), 403);
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('cpmk', 'kode')->where('mata_kuliah_id', $cpmk->mata_kuliah_id)->ignore($cpmk->id)],
            'deskripsi' => ['required', 'string'],
        ]);
        Audit::catat('cpmk', $cpmk->id, $cpmk->only(['kode', 'deskripsi']), $data);
        $cpmk->update($data);

        return back()->with('sukses', 'CPMK diperbarui.');
    }

    public function hapusCpmk(Request $request, Cpmk $cpmk)
    {
        abort_unless($this->bolehKelola($request, $cpmk->mata_kuliah_id), 403);
        $mhs = \App\Models\HasilCpmk::where('cpmk_id', $cpmk->id)->join('peserta_kuliah', 'peserta_kuliah.id', '=', 'hasil_cpmk.peserta_kuliah_id')->pluck('peserta_kuliah.mahasiswa_id')->all();
        Audit::catat('cpmk', $cpmk->id, $cpmk->only(['kode', 'deskripsi']), null);
        $cpmk->delete();
        Penilaian::hitungCplMahasiswa($mhs);

        return back()->with('sukses', 'CPMK dihapus.');
    }

    /** UC-10: tandai CPL yang dipetakan ke satu CPMK. Bobot baru = 0 sampai ditetapkan Admin. */
    public function simpanCpmkCpl(Request $request, Cpmk $cpmk)
    {
        abort_unless($this->bolehKelola($request, $cpmk->mata_kuliah_id), 403);
        $boleh = $cpmk->mataKuliah->cpl()->pluck('cpl.id')->all();
        $pilih = array_values(array_intersect(array_map('intval', $request->input('cpl', [])), $boleh));
        $lama = $cpmk->cplMap()->pluck('cpl_id')->all();

        CpmkCpl::where('cpmk_id', $cpmk->id)->whereNotIn('cpl_id', $pilih)->delete();
        foreach (array_diff($pilih, $lama) as $cplId) {
            CpmkCpl::create(['cpmk_id' => $cpmk->id, 'cpl_id' => $cplId, 'bobot' => 0]);
        }
        Audit::catat('cpmk_cpl', $cpmk->id, $lama, $pilih);
        $mhs = \App\Models\PesertaKuliah::whereIn('kelas_kuliah_id', $cpmk->mataKuliah->kelas()->pluck('id'))->pluck('mahasiswa_id')->all();
        Penilaian::hitungCplMahasiswa($mhs);

        return back()->with('sukses', 'Pemetaan CPMK–CPL tersimpan. Bobot kontribusi baru bernilai 0 hingga ditetapkan Admin Prodi.');
    }

    /** UC-11 Bobot kontribusi CPL (Admin) */
    public function bobot()
    {
        $cpl = Cpl::with(['cpmkMap.cpmk.mataKuliah'])->orderBy('kode')->get();

        return view('pemetaan.bobot', compact('cpl'));
    }

    public function simpanBobot(Request $request, Cpl $cpl)
    {
        $request->validate(['bobot' => ['required', 'array'], 'bobot.*' => ['required', 'numeric', 'between:0,100']]);
        $baris = $cpl->cpmkMap()->get()->keyBy('id');
        $input = collect($request->bobot)->only($baris->keys()->all());
        $total = (float) $input->sum();
        if ($total > 0 && abs($total - 100) > 0.01) {
            return back()->withInput()->with('galat', "Total bobot {$cpl->kode} = ".fmt($total)."%. Harus tepat 100% (atau 0 bila belum ditetapkan).");
        }

        $lama = $baris->map->bobot->all();
        foreach ($input as $id => $b) {
            $baris[$id]->update(['bobot' => $b]);
        }
        Audit::catat('cpmk_cpl', $cpl->id, $lama, $input->all());
        $mhs = \App\Models\Mahasiswa::pluck('id')->all();
        Penilaian::hitungCplMahasiswa($mhs);

        return back()->with('sukses', "Bobot kontribusi {$cpl->kode} tersimpan dan CPL dihitung ulang.");
    }
}
