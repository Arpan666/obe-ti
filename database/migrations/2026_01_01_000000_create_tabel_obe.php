<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 19 tabel basis data db_obe_ti sesuai rancangan sistem.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 30)->unique(); // admin_prodi, dosen, kaprodi
            $t->timestamps();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $t->string('nama', 100);
            $t->string('email', 120)->unique();
            $t->string('password');
            $t->boolean('aktif')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('dosen', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('nidn', 30)->nullable()->unique();
            $t->string('nama', 100);
            $t->timestamps();
        });

        Schema::create('mahasiswa', function (Blueprint $t) {
            $t->id();
            $t->string('nim', 30)->unique();
            $t->string('nama', 100);
            $t->unsignedSmallInteger('angkatan')->index();
            $t->timestamps();
        });

        Schema::create('tahun_akademik', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20); // contoh 2026/2027
            $t->string('semester', 10); // Ganjil / Genap
            $t->boolean('aktif')->default(false);
            $t->timestamps();
            $t->unique(['kode', 'semester']);
        });

        Schema::create('cpl', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->text('deskripsi');
            $t->string('kurikulum', 30)->default('OBE 2024');
            $t->timestamps();
        });

        Schema::create('mata_kuliah', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 20)->unique();
            $t->string('nama', 150);
            $t->unsignedTinyInteger('sks')->default(2);
            $t->unsignedTinyInteger('semester')->default(1);
            $t->string('kurikulum', 30)->default('OBE 2024');
            $t->timestamps();
        });

        Schema::create('cpl_mata_kuliah', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cpl_id')->constrained('cpl')->cascadeOnDelete();
            $t->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['cpl_id', 'mata_kuliah_id']);
        });

        Schema::create('kelas_kuliah', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->restrictOnDelete();
            $t->foreignId('tahun_akademik_id')->constrained('tahun_akademik')->restrictOnDelete();
            $t->string('nama_kelas', 20);
            $t->timestamps();
            $t->unique(['mata_kuliah_id', 'tahun_akademik_id', 'nama_kelas']);
        });

        Schema::create('dosen_mengajar', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_kuliah_id')->constrained('kelas_kuliah')->cascadeOnDelete();
            $t->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['kelas_kuliah_id', 'dosen_id']);
        });

        Schema::create('peserta_kuliah', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_kuliah_id')->constrained('kelas_kuliah')->cascadeOnDelete();
            $t->foreignId('mahasiswa_id')->constrained('mahasiswa')->restrictOnDelete();
            $t->timestamps();
            $t->unique(['kelas_kuliah_id', 'mahasiswa_id']);
        });

        Schema::create('cpmk', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $t->string('kode', 20);
            $t->text('deskripsi');
            $t->timestamps();
            $t->unique(['mata_kuliah_id', 'kode']);
        });

        Schema::create('cpmk_cpl', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cpmk_id')->constrained('cpmk')->cascadeOnDelete();
            $t->foreignId('cpl_id')->constrained('cpl')->cascadeOnDelete();
            $t->decimal('bobot', 5, 2)->default(0); // bobot kontribusi (%), total 100 per CPL
            $t->timestamps();
            $t->unique(['cpmk_id', 'cpl_id']);
        });

        Schema::create('komponen_asesmen', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kelas_kuliah_id')->constrained('kelas_kuliah')->cascadeOnDelete();
            $t->foreignId('cpmk_id')->constrained('cpmk')->cascadeOnDelete();
            $t->string('nama', 60); // Tugas, UTS, UAS, Proyek, dst.
            $t->decimal('bobot', 5, 2); // total 100 per CPMK per kelas
            $t->timestamps();
        });

        Schema::create('nilai_asesmen', function (Blueprint $t) {
            $t->id();
            $t->foreignId('peserta_kuliah_id')->constrained('peserta_kuliah')->cascadeOnDelete();
            $t->foreignId('komponen_asesmen_id')->constrained('komponen_asesmen')->cascadeOnDelete();
            $t->decimal('nilai', 5, 2)->nullable(); // 0-100, kosong bila belum diisi
            $t->timestamps();
            $t->unique(['peserta_kuliah_id', 'komponen_asesmen_id']);
        });

        Schema::create('hasil_cpmk', function (Blueprint $t) {
            $t->id();
            $t->foreignId('peserta_kuliah_id')->constrained('peserta_kuliah')->cascadeOnDelete();
            $t->foreignId('cpmk_id')->constrained('cpmk')->cascadeOnDelete();
            $t->decimal('nilai', 5, 2);
            $t->boolean('tercapai')->default(false);
            $t->timestamps();
            $t->unique(['peserta_kuliah_id', 'cpmk_id']);
        });

        Schema::create('hasil_cpl', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $t->foreignId('cpl_id')->constrained('cpl')->cascadeOnDelete();
            $t->decimal('nilai', 5, 2);
            $t->boolean('tercapai')->default(false);
            $t->decimal('bobot_terisi', 5, 2)->default(100); // % bobot CPL yang sudah punya nilai CPMK
            $t->timestamps();
            $t->unique(['mahasiswa_id', 'cpl_id']);
        });

        Schema::create('pengaturan_penilaian', function (Blueprint $t) {
            $t->id();
            $t->string('kunci', 50)->unique();
            $t->string('nilai', 50);
            $t->string('keterangan')->nullable();
            $t->timestamps();
        });

        Schema::create('riwayat_perubahan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('tabel', 50);
            $t->unsignedBigInteger('record_id')->nullable();
            $t->text('nilai_lama')->nullable();
            $t->text('nilai_baru')->nullable();
            $t->timestamp('waktu')->useCurrent();
            $t->index(['tabel', 'record_id']);
        });
    }

    public function down(): void
    {
        foreach ([
            'riwayat_perubahan', 'pengaturan_penilaian', 'hasil_cpl', 'hasil_cpmk', 'nilai_asesmen',
            'komponen_asesmen', 'cpmk_cpl', 'cpmk', 'peserta_kuliah', 'dosen_mengajar', 'kelas_kuliah',
            'cpl_mata_kuliah', 'mata_kuliah', 'cpl', 'tahun_akademik', 'mahasiswa', 'dosen', 'users', 'roles',
        ] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
