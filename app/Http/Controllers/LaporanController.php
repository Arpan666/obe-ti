<?php

namespace App\Http\Controllers;

use App\Models\HasilCpl;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /** UC-21 */
    public function index()
    {
        $kelas = KelasKuliah::with(['mataKuliah', 'tahunAkademik'])->orderByDesc('tahun_akademik_id')->get()->sortBy('mataKuliah.nama')->values();

        return view('laporan.index', [
            'kelas' => $kelas,
            'daftarAngkatan' => Mahasiswa::distinct()->orderByDesc('angkatan')->pluck('angkatan'),
        ]);
    }

    public function cpmk(KelasKuliah $kelas)
    {
        $data = HasilController::dataKelas($kelas);

        return $this->pdf('laporan.pdf_cpmk', $data, 'Laporan-CPMK-'.$kelas->mataKuliah->kode.'-'.$kelas->nama_kelas.'.pdf', 'portrait');
    }

    public function cpl(Request $request)
    {
        $angkatan = $request->filled('angkatan') ? (int) $request->angkatan : null;
        $data = HasilController::dataCpl($angkatan);
        $mhs = Mahasiswa::when($angkatan, fn ($q) => $q->where('angkatan', $angkatan))->orderBy('nim')->get();
        $nilai = HasilCpl::whereIn('mahasiswa_id', $mhs->pluck('id'))->get()->groupBy('mahasiswa_id');
        $data += ['mahasiswa' => $mhs->filter(fn ($m) => $nilai->has($m->id))->values(), 'nilai' => $nilai];

        return $this->pdf('laporan.pdf_cpl', $data, 'Laporan-CPL-'.($angkatan ?: 'Prodi').'.pdf', 'landscape');
    }

    private function pdf(string $view, array $data, string $nama, string $kertas)
    {
        $opsi = new Options;
        $opsi->set('isRemoteEnabled', false);
        $pdf = new Dompdf($opsi);
        $pdf->loadHtml(view($view, $data)->render());
        $pdf->setPaper('A4', $kertas);
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$nama.'"',
        ]);
    }
}
