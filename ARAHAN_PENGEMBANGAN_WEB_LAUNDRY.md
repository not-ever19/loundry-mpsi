# Arahan Pengembangan Web Aplikasi Laundry

## 1. Tujuan Produk

Buat aplikasi manajemen laundry berbasis web untuk menggantikan pencatatan transaksi manual. Aplikasi harus membantu petugas mencatat pesanan dan menghitung biaya, memudahkan pelanggan mengecek status cucian, serta memberi pemilik rekap transaksi dan pendapatan.

Dokumen ini menjadi arahan kerja untuk tim pengembang berdasarkan proposal Kelompok 7. Fitur yang disebut sebagai **fitur lanjutan** bukan bagian dari MVP dan perlu persetujuan klien sebelum dikerjakan.

## 2. Pengguna dan Hak Akses

| Peran | Tanggung jawab dan akses |
|---|---|
| Admin/Pemilik | Mengelola akun petugas, data layanan dan tarif, melihat transaksi, serta membuka laporan. |
| Petugas | Mengelola data pelanggan, membuat transaksi, mencari riwayat, dan memperbarui status pesanan. |
| Pelanggan | Mengecek status dan ringkasan pesanannya sendiri melalui nomor nota atau akun pelanggan. |

Batasi setiap pengguna pada data dan tindakan yang diperlukan untuk perannya. Halaman cek status publik tidak boleh menampilkan data pribadi yang tidak diperlukan.

## 3. Fitur Wajib MVP

1. **Login dan hak akses** untuk admin, petugas, dan pelanggan.
2. **Data pelanggan** untuk menyimpan dan mencari pelanggan agar transaksi berikutnya lebih cepat.
3. **Manajemen layanan dan tarif** yang hanya dapat dikelola admin.
4. **Pembuatan transaksi** dengan informasi pelanggan, layanan, berat cucian, dan tanggal masuk.
5. **Perhitungan biaya otomatis** berdasarkan berat cucian dan tarif layanan yang berlaku. Tampilkan rincian perhitungan dan total sebelum transaksi disimpan.
6. **Nomor nota unik** sebagai identitas transaksi. Sediakan tampilan nota yang dapat dicetak.
7. **Pembaruan dan pemantauan status** dengan urutan:
   - Diterima
   - Proses Cuci
   - Proses Kering
   - Siap Diambil
   - Selesai
8. **Pencarian riwayat transaksi** menggunakan nama pelanggan atau nomor nota.
9. **Halaman cek status pelanggan** menggunakan nomor nota atau akun, dengan informasi pesanan yang relevan.
10. **Laporan transaksi dan pendapatan** yang dapat difilter berdasarkan rentang tanggal serta diringkas per hari, minggu, atau bulan.
11. **Tampilan responsif** yang nyaman digunakan melalui komputer maupun ponsel.

## 4. Arahan Halaman

- **Login:** formulir sederhana, jelas, dan menampilkan pesan validasi yang mudah dipahami.
- **Dashboard admin/pemilik:** ringkasan jumlah pesanan dan pendapatan, daftar pesanan terbaru, serta akses cepat ke transaksi dan laporan.
- **Dashboard petugas:** pesanan yang perlu diproses, pencarian transaksi, dan tombol untuk membuat pesanan baru.
- **Transaksi baru:** formulir pelanggan, layanan, berat, tanggal masuk, rincian tarif, dan total biaya. Cegah pengiriman formulir ganda ketika tombol simpan ditekan berulang.
- **Daftar transaksi:** nomor nota, pelanggan, tanggal masuk, layanan, total, dan status; sediakan pencarian serta filter yang praktis.
- **Detail/nota pesanan:** ringkasan transaksi dan riwayat perubahan status; format nota mudah dicetak.
- **Cek status pelanggan:** masukan nomor nota atau akses akun pelanggan, lalu tampilkan status dan ringkasan pesanan tanpa membocorkan pesanan milik orang lain.
- **Layanan dan tarif:** daftar layanan, tarif, dan tindakan tambah/ubah/nonaktifkan untuk admin.
- **Laporan:** filter periode, ringkasan pendapatan dan jumlah transaksi, serta tabel transaksi yang mendasari rekap.

## 5. Alur Kerja Utama

1. Petugas memilih pelanggan yang sudah ada atau memasukkan data pelanggan baru.
2. Petugas memilih layanan dan memasukkan berat cucian.
3. Sistem menghitung total berdasarkan tarif aktif, lalu menampilkan rincian untuk diperiksa.
4. Setelah disimpan, sistem membuat nomor nota dan transaksi berstatus **Diterima**.
5. Petugas memperbarui status sesuai tahap pengerjaan sampai **Selesai**.
6. Pelanggan mengecek status memakai nomor nota atau akun.
7. Admin/pemilik memilih periode laporan untuk melihat transaksi dan pendapatan.

## 6. Arahan Teknis

- Ikuti arsitektur tiga lapis: antarmuka web, logika aplikasi, dan basis data.
- Teknologi yang direncanakan dalam proposal: **PHP 8, Laravel, Bootstrap, JavaScript, dan MySQL 8**.
- Siapkan aplikasi agar dapat dipasang pada **VPS Linux Ubuntu dengan Nginx**.
- Validasi data di server; gunakan perlindungan bawaan Laravel terhadap CSRF, XSS, dan SQL injection.
- Simpan kata sandi sebagai hash, wajibkan HTTPS pada deployment, dan terapkan otorisasi pada setiap aksi penting.
- Catat waktu pembuatan transaksi dan perubahan status agar aktivitas pesanan dapat ditelusuri.
- Jadwalkan backup basis data harian di lokasi terpisah dari server utama; pertahankan retensi sesuai proposal dan uji proses pemulihan.
- Jangan menambahkan payment gateway, integrasi WhatsApp/SMS/email, aplikasi mobile native, atau pengelolaan banyak cabang ke MVP.

## 7. Arahan Desain dan Pengalaman Pengguna

- Utamakan proses petugas yang cepat: tombol aksi utama mudah ditemukan dan formulir tidak meminta data yang tidak diperlukan.
- Gunakan label status yang konsisten dan mudah dibedakan. Jangan hanya mengandalkan warna untuk menyampaikan status.
- Tampilkan rupiah dengan format yang konsisten dan rincian biaya sebelum transaksi disimpan.
- Berikan konfirmasi untuk aksi penting, serta pesan sukses atau kesalahan yang jelas.
- Pastikan tabel, formulir, navigasi, dan nota tetap dapat digunakan pada layar ponsel.
- Gunakan bahasa Indonesia yang sederhana dan konsisten di seluruh aplikasi.

## 8. Kriteria Penerimaan MVP

- Admin dapat masuk dan mengelola layanan serta tarif; petugas tidak dapat mengubah tarif.
- Petugas dapat membuat transaksi dan sistem menghitung total dari berat serta tarif layanan yang dipilih.
- Setiap transaksi tersimpan dengan nomor nota unik dan status awal **Diterima**.
- Petugas dapat memperbarui status melalui tahapan yang ditentukan dan pelanggan dapat melihat status pesanannya sendiri.
- Admin/petugas dapat mencari transaksi berdasarkan nama pelanggan atau nomor nota sesuai hak akses.
- Admin/pemilik dapat melihat laporan berdasarkan periode dan mencocokkan ringkasan dengan daftar transaksi pada periode yang sama.
- Formulir menolak data tidak valid dengan pesan yang jelas; pengguna tanpa hak tidak dapat membuka atau mengubah fungsi yang dibatasi.
- Alur utama dapat digunakan pada komputer dan ponsel, dan nota dapat dicetak dari browser.

## 9. Saran Fitur Tambahan

Tambahkan setelah fitur wajib stabil dan kebutuhan klien dikonfirmasi:

### Prioritas tinggi

- **Estimasi waktu selesai** pada transaksi agar pelanggan tahu perkiraan pengambilan.
- **Riwayat perubahan status** yang menampilkan waktu dan petugas yang melakukan perubahan.
- **Ekspor laporan ke CSV/Excel atau PDF** untuk pencatatan dan administrasi.
- **Pencarian dan filter lanjutan**, misalnya berdasarkan status, layanan, dan tanggal.
- **Konfirmasi pembayaran manual** (belum dibayar/lunas) bila proses operasional laundry membutuhkannya; ini berbeda dari pembayaran online.

### Prioritas berikutnya

- **Notifikasi perubahan status** melalui WhatsApp atau email, jika klien menyetujui biaya, penyedia, dan pengelolaan persetujuan pelanggan.
- **Diskon atau promo** dengan aturan yang dapat ditetapkan admin.
- **Dashboard analitik sederhana**, seperti layanan paling banyak dipilih dan tren transaksi.
- **Program pelanggan loyal** atau pencatatan poin setelah aturan bisnisnya disepakati.

Fitur tambahan tidak boleh menghambat penyelesaian MVP. Tetapkan prioritas dan biaya secara terpisah bersama klien.

## 10. Hal yang Perlu Diputuskan Bersama Klien

Sebelum implementasi, konfirmasikan:

- Apakah perhitungan memiliki berat minimum, pembulatan berat, biaya tambahan, atau tarif berbeda per satuan.
- Apakah tanggal selesai merupakan estimasi atau janji layanan.
- Apakah pelanggan akan menggunakan akun, nomor nota, atau keduanya untuk mengecek status.
- Data pelanggan apa yang wajib disimpan dan berapa lama data transaksi dipertahankan.
- Apakah transaksi boleh dibatalkan atau dikoreksi, siapa yang berhak, dan bagaimana riwayat koreksinya dicatat.
- Format nota, periode laporan, dan kebijakan bila tarif berubah setelah transaksi dibuat.

Keputusan tersebut perlu ditulis sebagai aturan bisnis sebelum pengembangan dimulai agar perilaku sistem konsisten.
