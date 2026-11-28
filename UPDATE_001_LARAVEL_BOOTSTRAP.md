# Update 001 — Fondasi Laravel

Tanggal: 2026-11-28

## Perubahan

- Meng-clone repository `loundry-mpsi` dan menarik commit terbaru (`609c41e`).
- Menjaga file existing `README` dan `ARAHAN_PENGEMBANGAN_WEB_LAUNDRY.md`.
- Menyiapkan fondasi aplikasi Laravel 13.11 dengan PHP 8.5 di root repository.
- Menginstal Laravel Boost sebagai dependency development dan menjalankan `boost:install`.
- Mengaktifkan panduan Boost, skill Laravel, dan MCP server untuk agent.
- Mengubah koneksi database lokal ke SQLite agar aplikasi dapat dijalankan tanpa MySQL; konfigurasi MySQL tetap tersedia lewat environment variable untuk deployment VPS.

## File baru utama

- `composer.json`, `composer.lock`
- `artisan`
- `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`, `tests/`
- `.env.example`, `.gitignore`
- `AGENTS.md` (panduan Laravel Boost)
- Update ini

## Verifikasi

- `php -v` → PHP 8.5.7
- `composer -V` → Composer 2.10.0
- `php artisan boost:install` berhasil
- Migrasi dasar Laravel berhasil dijalankan pada SQLite lokal.

## Catatan

Sesuai arahan, target produksi tetap **VPS Ubuntu + Nginx + MySQL 8**. SQLite hanya dipakai untuk pengembangan dan testing lokal.
