# Update 006 — Dashboard, Portal Pelanggan, Cek Status Publik, dan Laporan

Tanggal: 2026-11-28

## Perubahan

- Menyelesaikan dashboard admin/petugas dengan ringkasan pesanan, pendapatan, jumlah per status, dan pesanan terbaru.
- Menyelesaikan portal pelanggan yang hanya menampilkan pesanan milik akun yang sedang masuk.
- Menambahkan halaman cek status publik berdasarkan nomor nota dan nomor telepon, dengan pembatasan 20 permintaan per menit per alamat IP.
- Hasil cek status publik sengaja tidak menampilkan nama, email, atau alamat pelanggan.
- Menyelesaikan laporan transaksi dan pendapatan dengan filter rentang tanggal serta ringkasan per hari, minggu, atau bulan.
- Menambahkan validasi pada filter laporan dan merapikan urutan tanggal bila pengguna terbalik mengisi rentang.

## File baru utama

- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/CustomerPortalController.php`
- `app/Http/Controllers/PublicStatusController.php`
- `app/Http/Controllers/ReportController.php`
- `resources/views/dashboard.blade.php`
- `resources/views/portal/*.blade.php`
- `resources/views/status/*.blade.php`
- `resources/views/reports/index.blade.php`
- Update ini

## Verifikasi

- Rute `portal/{transaction}` dilindungi oleh autentikasi dan policy transaksi.
- Rute laporan hanya dapat diakses admin.
- Verifikasi otomatis ditambahkan pada tahap pengujian berikutnya.

## Catatan

Halaman cek status publik memakai kombinasi nomor nota dan telepon agar orang lain yang mengetahui nomor nota saja tidak dapat melihat ringkasan pesanan.
