# Update 002 — Struktur Data dan Model Domain

Tanggal: 2026-11-28

## Perubahan

- Menambahkan kolom `role` pada `users` dengan nilai `admin`, `petugas`, atau `pelanggan`.
- Membuat tabel `customers`, `laundry_services`, `laundry_transactions`, dan `status_histories`.
- Menambahkan enum `App\UserRole` dan `App\TransactionStatus` sesuai urutan status pada arahan.
- Membuat model Eloquent beserta relasi, cast, dan scope pencarian:
  - `Customer` memiliki relasi ke `User` dan transaksi.
  - `LaundryService` menyimpan tarif per kilogram dan status aktif/nonaktif.
  - `LaundryTransaction` menyimpan nomor nota unik, berat, tarif yang disalin saat transaksi dibuat, total, status, dan waktu masuk.
  - `StatusHistory` mencatat setiap perubahan status beserta petugas pengubahnya.
- Menambahkan factory dan seeder untuk akun contoh, layanan, pelanggan, transaksi, serta riwayat status.
- Mengunci nomor nota dengan constraint `unique` di database.

## File baru utama

- `app/UserRole.php`
- `app/TransactionStatus.php`
- `app/Models/Customer.php`
- `app/Models/LaundryService.php`
- `app/Models/LaundryTransaction.php`
- `app/Models/StatusHistory.php`
- `database/migrations/2026_11_28_0819*_*.php`
- `database/factories/*Factory.php`
- `database/seeders/*Seeder.php`
- Update ini

## Verifikasi

- `php artisan migrate:fresh --seed --force` berhasil.
- Data contoh: 3 pengguna, 4 layanan, 4 pelanggan, 5 transaksi dengan status berurutan.

## Catatan

Tarif disalin ke `price_per_kg` pada transaksi agar perubahan tarif di masa depan tidak mengubah total transaksi lama.
