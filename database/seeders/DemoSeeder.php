<?php

namespace Database\Seeders;

use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\CpmkCpl;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\NilaiAsesmen;
use App\Models\PesertaKuliah;
use App\Models\TahunAkademik;
use App\Services\Penilaian;
use Illuminate\Database\Seeder;

/**
 * Data contoh (opsional) untuk mencoba sistem: php artisan db:seed --class=DemoSeeder
 * Dua mata kuliah, 15 mahasiswa, nilai acak tetap. Hapus data ini sebelum dipakai sungguhan.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);
        mt_srand(42);

        $ta = TahunAkademik::firstOrCreate(['kode' => '2026/2027', 'semester' => 'Ganjil'], ['aktif' => true]);
        $dosen = Dosen::first();

        $cpl4 = Cpl::where('kode', 'CPL-04')->first();
        $cpl5 = Cpl::where('kode', 'CPL-05')->first();

        $mkDef = [
            ['TIK301', 'Pemrograman Web', $cpl4, [
                ['CPMK-1', 'Merancang aplikasi web dinamis', 40, [['Tugas', 40], ['UTS', 60]]],
                ['CPMK-2', 'Membangun aplikasi web berbasis framework', 35, [['Tugas', 50], ['Proyek', 50]]],
                ['CPMK-3', 'Menguji dan men-deploy aplikasi web', 25, [['UAS', 100]]],
            ]],
            ['TIK302', 'Basis Data', $cpl5, [
                ['CPMK-1', 'Merancang basis data relasional', 50, [['Tugas', 40], ['UTS', 60]]],
                ['CPMK-2', 'Menulis kueri SQL lanjut', 50, [['Praktikum', 50], ['UAS', 50]]],
            ]],
        ];

        $mhs = collect();
        for ($i = 1; $i <= 15; $i++) {
            $ang = $i <= 10 ? 2023 : 2024;
            $mhs->push(Mahasiswa::firstOrCreate(['nim' => sprintf('%d%04d', $ang, $i)], ['nama' => 'Mahasiswa Contoh '.sprintf('%02d', $i), 'angkatan' => $ang]));
        }

        foreach ($mkDef as [$kode, $nama, $cpl, $daftarCpmk]) {
            $mk = MataKuliah::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'sks' => 3, 'semester' => 5, 'kurikulum' => 'OBE 2024']);
            $mk->cpl()->syncWithoutDetaching([$cpl->id]);
            $kelas = KelasKuliah::firstOrCreate(['mata_kuliah_id' => $mk->id, 'tahun_akademik_id' => $ta->id, 'nama_kelas' => 'A']);
            $kelas->dosen()->syncWithoutDetaching([$dosen->id]);
            $peserta = $mhs->map(fn ($m) => PesertaKuliah::firstOrCreate(['kelas_kuliah_id' => $kelas->id, 'mahasiswa_id' => $m->id]));

            foreach ($daftarCpmk as [$kodeCpmk, $desk, $bobotCpl, $komponen]) {
                $cpmk = Cpmk::firstOrCreate(['mata_kuliah_id' => $mk->id, 'kode' => $kodeCpmk], ['deskripsi' => $desk]);
                CpmkCpl::updateOrCreate(['cpmk_id' => $cpmk->id, 'cpl_id' => $cpl->id], ['bobot' => $bobotCpl]);
                foreach ($komponen as [$namaK, $bobotK]) {
                    $k = $kelas->komponen()->firstOrCreate(['cpmk_id' => $cpmk->id, 'nama' => $namaK], ['bobot' => $bobotK]);
                    foreach ($peserta as $p) {
                        NilaiAsesmen::firstOrCreate(['peserta_kuliah_id' => $p->id, 'komponen_asesmen_id' => $k->id], ['nilai' => mt_rand(4500, 9800) / 100]);
                    }
                }
            }
        }

        Penilaian::hitungSemua();
    }
}
