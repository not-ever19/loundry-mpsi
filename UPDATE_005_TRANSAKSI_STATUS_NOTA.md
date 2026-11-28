# Update 005 — Transaksi, Perhitungan Biaya, Status, dan Nota

Tanggal: 2026-11-28

## Perubahan

- Menyelesaikan pembuatan transaksi dengan pilihan pelanggan lama atau input pelanggan baru dalam satu formulir.
- Menyalin tarif layanan yang aktif ke dalam transaksi, lalu menghitung total otomatis dari berat dikali tarif.
- Membuat nomor nota unik dengan pola `INV-YYYYMMDD-XXXXXX` dan constraint unik di database.
- Menetapkan status awal **Diterima** dan mencatat riwayat status pertama saat transaksi dibuat.
- Menambahkan token submission sekali pakai dan menonaktifkan tombol simpan lewat JavaScript untuk mencegah pengiriman formulir ganda.
- Menyelesaikan pencarian riwayat transaksi berdasarkan nomor nota atau nama pelanggan, dengan filter status dan rentang tanggal.
- Menyelesaikan detail transaksi, riwayat perubahan status, dan nota yang dapat dicetak dari browser.
- Membatasi perubahan status hanya ke tahap berikutnya: Diterima → Proses Cuci → Proses Kering → Siap Diambil → Selesai.
- Mencatat waktu selesai otomatis ketika status menjadi **Selesai**.

## File baru utama

- `app/Http/Controllers/LaundryTransactionController.php`
- `app/Http/Controllers/TransactionStatusController.php`
- `app/Http/Requests/StoreLaundryTransactionRequest.php`
- `app/Http/Requests/UpdateTransactionStatusRequest.php`
- `resources/views/transactions/*.blade.php`
- Update ini

## Verifikasi

- `php artisan migrate:fresh --seed --force` berhasil sebelum tahap ini.
- Verifikasi alur penuh dilakukan setelah dashboard, portal pelanggan, cek status publik, dan laporan tersedia.

## Aturan bisnis sementara

Menunggu keputusan klien pada bagian 10 arahan, implementasi memakai asumsi berikut:

- Berat minimum 0,01 kg, maksimal 1000 kg, disimpan dua angka desimal.
- Tidak ada berat minimum komersial, pembulatan khusus, atau biaya tambahan.
- Tanggal selesai belum dijadikan janji layanan; sistem hanya mencatat waktu selesai aktual.
- Tarif yang berlaku adalah tarif aktif saat transaksi dibuat; perubahan tarif tidak mengubah transaksi lama.
- Pembatalan dan koreksi transaksi belum tersedia di MVP.
