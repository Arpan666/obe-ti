# Sistem Informasi Pengukuran dan Evaluasi CPMK dan CPL

Teknik Informatika — Politeknik Negeri Lhokseumawe. Laravel 12 + Blade + Tailwind (CDN) + MySQL `db_obe_ti`.

## Prasyarat
PHP 8.2 atau lebih baru (ekstensi: mbstring, xml, dom, gd, pdo_mysql, fileinfo), Composer, MySQL/MariaDB.
Perangkat yang cocok: Laragon atau XAMPP di Windows. Halaman memuat Tailwind dan Chart.js dari CDN, jadi perlu internet saat dipakai.

## Pasang (3 langkah)
1. Buat database kosong bernama `db_obe_ti` (utf8mb4). Bila perlu, ubah `DB_USERNAME` dan `DB_PASSWORD` di `.env.example` lebih dulu.
2. Jalankan `install.bat` (Windows) atau `./install.sh` (Linux/macOS). Skrip menyalin `.env`, menjalankan `composer install`, membuat `APP_KEY`, lalu `migrate --seed`.
3. `php artisan serve`, buka http://localhost:8000.

Manual: `copy .env.example .env` → `composer install` → `php artisan key:generate` → `php artisan migrate --seed`.

## Akun awal (GANTI setelah login)
| Peran | Email | Kata sandi |
|---|---|---|
| Admin Prodi | admin@obe.test | password |
| Dosen | dosen@obe.test | password |
| Kaprodi | kaprodi@obe.test | password |

## Data contoh (opsional)
`php artisan db:seed --class=DemoSeeder` mengisi 2 mata kuliah, 15 mahasiswa, dan nilai acak untuk mencoba alur. Jangan dijalankan di data produksi.

## Urutan kerja
1. Admin: isi deskripsi 12 CPL (Data Master › CPL), mata kuliah, mahasiswa, tahun akademik, buat kelas, tugaskan dosen, tambah peserta.
2. Admin: Pemetaan › Matriks CPL–Mata Kuliah.
3. Dosen: Pemetaan › susun CPMK, centang CPL yang dipetakan.
4. Admin: Pemetaan › Bobot Kontribusi CPL (total tiap CPL 100%).
5. Dosen: Input Nilai › atur komponen dan bobot (total 100% per CPMK), lalu isi nilai.
6. Semua peran: Hasil CPMK, Hasil CPL, Laporan PDF.

## Rumus
- CPMK mahasiswa: N = Σ (nilai komponen × bobot). Dihitung bila semua komponen terisi dan total bobot 100%.
- Ketercapaian kelas: K = Jk ÷ Jv × 100%.
- CPL mahasiswa: NCPL = Σ (N CPMK × bobot kontribusi). Bila baru sebagian CPMK bernilai, NCPL dinormalisasi pada bobot yang terisi (kolom "bobot terisi" menunjukkan kelengkapannya). Nilai CPMK terbaru (tahun akademik terakhir) yang dipakai.
- Statistik CPL: rata-rata NCPL dan % mahasiswa yang mencapai target, dua angka terpisah.
- Nilai huruf: Tabel Konversi PNL (A 80–100 … E 0–39). Batas A dapat diubah di Pengaturan.

## Parameter awal (Pengaturan, hanya Admin)
Batas nilai A 80, target CPMK 80, target CPL 80, target mahasiswa mencapai 70%. Mengubah parameter menghitung ulang seluruh capaian.

## Hak akses
Admin Prodi: data master, pemetaan, bobot, pengaturan, riwayat. Dosen: CPMK, komponen, nilai (hanya kelas yang diampu). Kaprodi: hanya lihat hasil, laporan, riwayat.

## Struktur
`app/Services/Penilaian.php` mesin hitung · `app/Support/Rumus.php` rumus murni · `app/Support/Master.php` definisi CRUD data master · `database/migrations` 19 tabel · `resources/views` tampilan.

## Produksi
Set `APP_ENV=production`, `APP_DEBUG=false`, arahkan root web server ke folder `public`, jalankan `php artisan config:cache route:cache`.
