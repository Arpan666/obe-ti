#!/usr/bin/env bash
# Instalasi otomatis (Linux/macOS). Prasyarat: PHP 8.2+, Composer, MySQL, database kosong "db_obe_ti".
set -e
[ -f .env ] || cp .env.example .env
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force --seed
echo
echo "Selesai. Jalankan: php artisan serve   lalu buka http://localhost:8000"
echo "Login awal: admin@obe.test / password  (segera ganti kata sandi)"
