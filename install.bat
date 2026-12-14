@echo off
REM Instalasi otomatis (Windows: Laragon / XAMPP). Jalankan dari folder proyek.
REM Prasyarat: PHP 8.2+, Composer, MySQL berjalan, database kosong "db_obe_ti" sudah dibuat.
if not exist .env copy .env.example .env
call composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force --seed
echo.
echo Selesai. Jalankan: php artisan serve   lalu buka http://localhost:8000
echo Login awal: admin@obe.test / password  (segera ganti kata sandi)
