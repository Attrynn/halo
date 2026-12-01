# Toko — Product Management

Aplikasi Laravel 12 untuk mengelola data produk toko melalui operasi CRUD.

## Kebutuhan Lingkungan

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB
- Laragon

Tidak diperlukan Node.js, npm, atau proses build frontend.

## Menjalankan Project

1. Clone repository.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Jalankan `php artisan key:generate`.
5. Buat database `db_toko` di MySQL.
6. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` jika diperlukan.
7. Jalankan `php artisan migrate`.
8. Jalankan `php artisan serve`.
9. Buka `http://localhost:8000`.

Bootstrap 5 sudah tersedia di dalam project, sehingga antarmuka tidak memerlukan koneksi internet atau proses build.
