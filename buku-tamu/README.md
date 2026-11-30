# Buku Tamu Sekolah

Aplikasi buku tamu sederhana berbasis Laravel. Pengunjung dapat mengisi formulir tanpa login; admin dapat masuk untuk melihat statistik, mengelola kunjungan, memfilter data, dan mengunduh laporan CSV.

## Menjalankan aplikasi

1. Buat database MySQL bernama `buku_tamu`.
2. Jika `.env` belum ada, salin `.env.example` menjadi `.env`. Atur `DB_USERNAME`, `DB_PASSWORD`, `ADMIN_USERNAME`, dan `ADMIN_PASSWORD` di `.env`. Gunakan password kuat, terutama jika aplikasi diakses melalui jaringan.
3. Jalankan perintah berikut dari folder proyek:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Masuk admin melalui tautan **Masuk admin** menggunakan username dan password dari `.env`.

Tanggal dan waktu kunjungan dicatat otomatis menggunakan zona waktu aplikasi (`Asia/Jakarta` secara default). Password admin disimpan dalam bentuk hash. Untuk pengujian, aplikasi menggunakan SQLite in-memory.
