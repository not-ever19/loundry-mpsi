# Update 007 — Pengujian Alur MVP

Tanggal: 2026-11-28

## Perubahan

- Menambahkan feature test untuk alur login, logout, pembatasan peranan, dan pembuatan akun petugas oleh admin.
- Menambahkan feature test untuk CRUD pelanggan, validasi nomor telepon, dan perlindungan penghapusan pelanggan yang masih memiliki transaksi.
- Menambahkan feature test untuk manajemen layanan oleh admin serta penolakan akses petugas.
- Menambahkan feature test untuk perhitungan total otomatis, nomor nota unik, status awal, riwayat status, pencegahan double submit, transisi status berurutan, pencarian transaksi, dan perlindungan data pelanggan.
- Menambahkan feature test untuk cek status publik berdasarkan nota dan telepon tanpa membocorkan data pribadi.
- Menambahkan feature test untuk filter laporan berdasarkan tanggal dan pengelompokan bulanan.

## File baru utama

- `tests/Feature/AuthFlowTest.php`
- `tests/Feature/CustomerManagementTest.php`
- `tests/Feature/LaundryServiceManagementTest.php`
- `tests/Feature/LaundryTransactionTest.php`
- `tests/Feature/PublicStatusTest.php`
- `tests/Feature/ReportTest.php`
- Update ini

## Verifikasi

- `php artisan test --compact tests/Feature` → 33 tests, 94 assertions, semua lulus.
- Verifikasi akhir: `php artisan test --compact` dan `vendor/bin/pint --dirty --format agent`.

## Catatan

Pengujian memakai SQLite in-memory sesuai konfigurasi `phpunit.xml`, sementara target deployment tetap MySQL 8.
