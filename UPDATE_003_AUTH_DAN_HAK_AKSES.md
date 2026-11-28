# Update 003 — Login dan Hak Akses

Tanggal: 2026-11-28

## Perubahan

- Menambahkan middleware `role` untuk membatasi rute berdasarkan peran.
- Menambahkan login dan logout berbasis session Laravel dengan hash kata sandi dan regenerasi session.
- Membatasi percobaan login menjadi 5 kali per menit per kombinasi email dan alamat IP.
- Membatasi pengecekan status publik menjadi 20 kali per menit per alamat IP.
- Menambahkan policy untuk `User`, `Customer`, `LaundryService`, dan `LaundryTransaction`.
- Mengarahkan pengguna setelah login: admin/petugas ke dashboard, pelanggan ke halaman pesanan.
- Menambahkan layout Bootstrap responsif, navigasi sesuai peran, dan halaman formulir login dengan pesan validasi Bahasa Indonesia.
- Mengaktifkan pencegahan lazy loading pada lingkungan non-produksi dan pengalihan HTTPS pada produksi.

## File baru utama

- `app/Http/Middleware/EnsureUserHasRole.php`
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Policies/*.php`
- `app/Providers/AppServiceProvider.php`
- `bootstrap/app.php`
- `routes/web.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/welcome.blade.php`
- Update ini

## Verifikasi

- Akun contoh tersedia setelah seeder: `admin@laundry.test`, `petugas@laundry.test`, `pelanggan@laundry.test` dengan kata sandi `password`.
- Verifikasi penuh menunggu controller halaman dashboard dan fitur lain tersedia.

## Catatan

Role tidak disimpan sebagai string bebas: `App\UserRole` menjadi satu-satunya sumber nilai peran.
