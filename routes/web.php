<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PemetaanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenilaianController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'masuk'])->middleware('throttle:10,1')->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/akun', [AuthController::class, 'akun'])->name('akun');
    Route::put('/akun', [AuthController::class, 'simpanAkun'])->name('akun.simpan');

    // Admin Prodi
    Route::middleware('peran:admin_prodi')->group(function () {
        Route::post('/master/mahasiswa/impor', [MasterController::class, 'imporMahasiswa'])->name('mahasiswa.impor');
        Route::get('/master/{slug}', [MasterController::class, 'index'])->name('master.index');
        Route::get('/master/{slug}/create', [MasterController::class, 'create'])->name('master.create');
        Route::post('/master/{slug}', [MasterController::class, 'store'])->name('master.store');
        Route::get('/master/{slug}/{id}/edit', [MasterController::class, 'edit'])->name('master.edit');
        Route::put('/master/{slug}/{id}', [MasterController::class, 'update'])->name('master.update');
        Route::delete('/master/{slug}/{id}', [MasterController::class, 'destroy'])->name('master.destroy');

        Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
        Route::post('/kelas/{kelas}/dosen', [KelasController::class, 'tambahDosen'])->name('kelas.dosen.tambah');
        Route::delete('/kelas/{kelas}/dosen/{dosen}', [KelasController::class, 'hapusDosen'])->name('kelas.dosen.hapus');
        Route::post('/kelas/{kelas}/peserta', [KelasController::class, 'tambahPeserta'])->name('kelas.peserta.tambah');
        Route::delete('/kelas/{kelas}/peserta/{peserta}', [KelasController::class, 'hapusPeserta'])->name('kelas.peserta.hapus');

        Route::get('/pemetaan/cpl-mk', [PemetaanController::class, 'cplMk'])->name('pemetaan.cplmk');
        Route::post('/pemetaan/cpl-mk', [PemetaanController::class, 'simpanCplMk'])->name('pemetaan.cplmk.simpan');
        Route::get('/pemetaan/bobot', [PemetaanController::class, 'bobot'])->name('pemetaan.bobot');
        Route::put('/pemetaan/bobot/{cpl}', [PemetaanController::class, 'simpanBobot'])->name('pemetaan.bobot.simpan');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
        Route::post('/pengaturan/hitung', [PengaturanController::class, 'hitung'])->name('pengaturan.hitung');
    });

    Route::get('/pengaturan/riwayat', [PengaturanController::class, 'riwayat'])->middleware('peran:admin_prodi,kaprodi')->name('pengaturan.riwayat');

    // CPMK dan nilai: dosen mengubah; admin & kaprodi hanya melihat
    Route::middleware('peran:admin_prodi,dosen,kaprodi')->group(function () {
        Route::get('/pemetaan/cpmk', [PemetaanController::class, 'cpmk'])->name('pemetaan.cpmk');
    });
    Route::middleware('peran:dosen')->group(function () {
        Route::post('/pemetaan/cpmk', [PemetaanController::class, 'simpanCpmk'])->name('pemetaan.cpmk.simpan');
        Route::put('/pemetaan/cpmk/{cpmk}', [PemetaanController::class, 'ubahCpmk'])->name('pemetaan.cpmk.ubah');
        Route::delete('/pemetaan/cpmk/{cpmk}', [PemetaanController::class, 'hapusCpmk'])->name('pemetaan.cpmk.hapus');
        Route::post('/pemetaan/cpmk/{cpmk}/cpl', [PemetaanController::class, 'simpanCpmkCpl'])->name('pemetaan.cpmk.cpl');

        Route::post('/nilai/{kelas}/komponen', [PenilaianController::class, 'tambahKomponen'])->name('nilai.komponen.tambah');
        Route::put('/nilai/{kelas}/komponen/{komponen}', [PenilaianController::class, 'ubahKomponen'])->name('nilai.komponen.ubah');
        Route::delete('/nilai/{kelas}/komponen/{komponen}', [PenilaianController::class, 'hapusKomponen'])->name('nilai.komponen.hapus');
        Route::post('/nilai/{kelas}/input', [PenilaianController::class, 'simpan'])->name('nilai.simpan');
    });

    Route::middleware('peran:admin_prodi,dosen')->group(function () {
        Route::get('/nilai', [PenilaianController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/{kelas}/komponen', [PenilaianController::class, 'komponen'])->name('nilai.komponen');
        Route::get('/nilai/{kelas}/input', [PenilaianController::class, 'input'])->name('nilai.input');
    });

    // Hasil dan laporan: semua peran
    Route::get('/hasil/cpmk', [HasilController::class, 'cpmk'])->name('hasil.cpmk');
    Route::get('/hasil/cpl', [HasilController::class, 'cpl'])->name('hasil.cpl');
    Route::get('/hasil/cpl/{cpl}', [HasilController::class, 'cplDetail'])->name('hasil.cpl.detail');
    Route::get('/hasil/mahasiswa/{mahasiswa}', [HasilController::class, 'mahasiswa'])->name('hasil.mahasiswa');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cpmk/{kelas}', [LaporanController::class, 'cpmk'])->name('laporan.cpmk');
    Route::get('/laporan/cpl', [LaporanController::class, 'cpl'])->name('laporan.cpl');
});
