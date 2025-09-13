# Sistem Informasi Manajemen Stok Daging Berbasis Web - Toko Putra Jaya Daging

Aplikasi ini dikembangkan sebagai solusi untuk membantu Toko Putra Jaya Daging dalam mengelola data stok barang daging secara efisien, akurat, dan terkomputerisasi. Sistem ini dirancang untuk menggantikan proses pencatatan manual yang rentan terhadap kesalahan dan keterlambatan informasi. Dengan adanya aplikasi ini, pemilik dan petugas toko dapat lebih mudah memantau arus stok daging masuk dan keluar, melakukan rekap data, serta menjaga ketersediaan barang secara optimal.

## Tujuan Pengembangan

Aplikasi ini dibuat untuk membantu pengelolaan gudang toko putra jaya daging khususnya pada stok berupa daging agar dapat dikelola dengan lebih tertib dan efisien.

## Target Pengguna

Aplikasi ini ditujukan untuk digunakan oleh:

- **Admin** (pemilik toko): memiliki akses penuh untuk mengelola data barang, petugas, penerimaan, pengeluaran, dan laporan.
- **Petugas**: memiliki akses terbatas untuk mencatat transaksi penerimaan dan pengeluaran stok barang.

## Fitur Utama

- Autentikasi login multi-role (Admin & Petugas)
- Manajemen data barang (tambah, ubah, hapus)
- Penerimaan stok (input stok masuk)
- Pengeluaran stok (input stok keluar)
- Rekap laporan penerimaan dan pengeluaran
- Cetak laporan dalam format siap cetak
- Dashboard informasi jumlah data

## Teknologi yang Digunakan

- PHP dengan framework CodeIgniter 3
- MySQL sebagai database
- Bootstrap untuk tampilan antarmuka (UI)
- AdminLTE Template untuk Dashboard

## Konfigurasi & Instalasi

1. Clone atau download repositori ini.
2. Simpan folder proyek ke dalam `htdocs` (jika menggunakan XAMPP v3.3.0 dan).
3. Buat database di phpMyAdmin v4.8.4, latest stable version: 4.9.11, lalu import file database yang tersedia (`db_inventori.sql`).
4. Atur konfigurasi database pada file: `application/config/db_inventori.php`.
5. Jalankan melalui browser dengan mengakses `http://localhost/inventori`.

## Akun Uji Coba

- **Admin**
  - Username: `admin`
  - Password: `admin`
- **Petugas**
  - Username: `PTGS19`
  - Password: `aliarsali`

---
