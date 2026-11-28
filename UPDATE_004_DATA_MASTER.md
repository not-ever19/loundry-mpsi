# Update 004 — Data Master Pelanggan, Layanan, dan Pengguna

Tanggal: 2026-11-28

## Perubahan

- Menyelesaikan CRUD pelanggan: daftar dengan pencarian nama/telepon, tambah, ubah, lihat, dan hapus.
- Mencegah penghapusan pelanggan yang masih memiliki transaksi.
- Menyelesaikan CRUD layanan dan tarif untuk admin: daftar, tambah, ubah, lihat, dan nonaktifkan.
- Mengubah aksi hapus layanan menjadi penonaktifan agar transaksi lama tetap dapat dibaca.
- Menambahkan pengelolaan akun pengguna untuk admin: daftar dengan filter peranan, tambah, ubah, lihat, dan hapus.
- Kata sandi pengguna tetap disimpan sebagai hash dan tidak pernah dikirim kembali ke tampilan.
- Hanya admin yang dapat mengakses halaman layanan, tarif, dan pengguna.

## File baru utama

- `app/Http/Controllers/CustomerController.php`
- `app/Http/Controllers/LaundryServiceController.php`
- `app/Http/Controllers/UserController.php`
- `app/Http/Requests/StoreUserRequest.php`
- `app/Http/Requests/UpdateUserRequest.php`
- `resources/views/customers/*.blade.php`
- `resources/views/services/*.blade.php`
- `resources/views/users/*.blade.php`
- Update ini

## Verifikasi

- `php artisan route:list` menunjukkan rute resource untuk `customers`, `services`, dan `users`.
- `php artisan test --compact` belum dijalankan pada tahap ini; verifikasi menyeluruh dilakukan setelah seluruh alur MVP tersedia.

## Catatan

Tarif disimpan per kilogram. Perubahan tarif tidak mengubah transaksi lama karena jumlah tarif disalin ke dalam transaksi saat pembuatan.
