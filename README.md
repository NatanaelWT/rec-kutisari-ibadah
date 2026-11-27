# REC Kutisari — Penatalayan Ibadah Umum

Aplikasi Laravel 12 mandiri untuk pengelolaan jadwal penatalayan Ibadah Umum (`kutisari.discipleship.my.id`), dipisahkan dari sistem Pemuridan REC agar fokus, ringan, dan mudah dipelihara.

## Fitur
- Login internal dengan proteksi brute-force (`percobaan_login`)
- Editor jadwal bulanan penatalayan Ibadah Umum per Minggu + ringkasan jumlah melayani
- Arsip jadwal bulanan & riwayat nama pelayan
- Ekspor jadwal bulanan ke gambar PNG (`/ibadah/penatalayan/gambar`)
- Ganti password akun (`/pengaturan`)

## Database
Default menggunakan **SQLite** (`database/database.sqlite`, mode WAL + foreign keys aktif) agar sederhana, transaksional, dan mudah di-backup. Dapat dialihkan ke MySQL/MariaDB kapan saja melalui `.env`.

## Menjalankan Lokal
```bash
composer install
php artisan key:generate
php artisan migrate --force
php artisan serve --host=127.0.0.1 --port=8000
```

## Verifikasi
```bash
php artisan test
php artisan rec:schema-health
```
