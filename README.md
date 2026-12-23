# SmartKantin

SmartKantin adalah aplikasi pemesanan kantin berbasis Laravel. Pembeli dapat memilih tenant dan memesan dari meja, tenant mengelola menu serta pesanan, dan kasir memantau transaksi.

## Teknologi dan kebutuhan

- PHP 8.1 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, dan `fileinfo`.
- MySQL 8 atau MariaDB.
- Composer hanya diperlukan jika folder `vendor` belum tersedia.
- Tampilan menggunakan CDN (Tailwind CSS, ikon, dan beberapa pustaka JavaScript), jadi browser perlu koneksi internet. NPM/Vite tidak diperlukan untuk menjalankan aplikasi ini.
- Untuk Windows, Laragon atau XAMPP dapat digunakan untuk menjalankan MySQL.

## Menjalankan di Windows

Jalankan langkah berikut dari folder proyek.

### 1. Nyalakan MySQL

Di Laragon, klik **Start All** (atau nyalakan MySQL dari XAMPP). Pastikan MySQL aktif pada port `3306`.

Periksa file `.env` pada bagian database. Contoh konfigurasi Laragon/XAMPP standar:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartkantin
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` jika instalasi MySQL-mu menggunakan akun atau kata sandi berbeda.

Jika file `.env` belum ada, salin template lalu sesuaikan konfigurasi database:

```powershell
Copy-Item .env.example .env
```

Jangan masukkan kata sandi lokal ke `.env.example` atau commit file `.env`.

### 2. Siapkan database (cukup sekali)

Database `smartkantin` harus sudah berisi tabel aplikasi. Jika database belum dibuat atau masih kosong, impor file `smartkantin.sql` melalui phpMyAdmin:

1. Buka phpMyAdmin dari Laragon/XAMPP.
2. Pilih **Import**, lalu pilih `smartkantin.sql` di folder proyek.
3. Jalankan impor dan pastikan prosesnya berhasil.

Dump ini menyiapkan database dan data contoh. Jangan impor ulang ke database yang berisi data penting tanpa membuat backup terlebih dahulu.

Untuk memeriksa koneksi dan status tabel dari terminal:

```powershell
php artisan migrate:status
```

Perintah ini hanya memeriksa status; tidak menjalankan atau menghapus migration.

### 3. Siapkan aplikasi

Folder `vendor` sudah disertakan pada salinan proyek ini. Jika folder tersebut tidak ada, jalankan:

```powershell
composer install
```

Pastikan `.env` tersedia dan `APP_KEY` sudah terisi. Jika `APP_KEY` kosong, buat dengan:

```powershell
php artisan key:generate
```

Jika baru mengubah konfigurasi `.env`, bersihkan cache konfigurasi:

```powershell
php artisan config:clear
```

### 4. Jalankan server Laravel

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka **http://127.0.0.1:8000** di browser. Biarkan terminal server tetap terbuka selama aplikasi digunakan; tekan `Ctrl+C` untuk menghentikannya.

Jalankan perintah tersebut dari folder proyek. Jangan menambahkan alamat folder proyek sebagai argumen `php artisan serve`. Jika port `8000` sedang dipakai, pilih port lain, misalnya `--port=8001`, lalu buka `http://127.0.0.1:8001`.

## Jika halaman gagal dimuat

Halaman yang menampilkan “Failed to load page”, error 500, atau error koneksi sering kali disebabkan MySQL berhenti atau konfigurasi database tidak cocok.

1. Pastikan MySQL tetap aktif di Laragon/XAMPP. Laravel dan MySQL perlu sama-sama berjalan.
2. Jalankan `php artisan migrate:status` dari folder proyek untuk menguji koneksi database.
3. Jika muncul `SQLSTATE[HY000] [2002]` atau “connection refused”, MySQL belum berjalan, port tidak cocok, atau MySQL tidak dapat dijangkau. Nyalakan MySQL dan pastikan `DB_HOST`/`DB_PORT` di `.env` benar.
4. Jika muncul `Access denied` / `SQLSTATE[HY000] [1045]`, periksa `DB_USERNAME` dan `DB_PASSWORD` di `.env`.
5. Jika muncul “Unknown database”, buat/impor database `smartkantin` menggunakan langkah persiapan database di atas.
6. Setelah mengubah `.env`, jalankan `php artisan config:clear`, lalu muat ulang halaman.
7. Pastikan `php artisan serve` masih berjalan dan gunakan alamat/port yang ditampilkan di terminal.
8. Untuk melihat detail error Laravel, jalankan:

   ```powershell
   Get-Content .\storage\logs\laravel.log -Tail 80
   ```

   Untuk halaman scan kamera, gunakan `localhost` atau HTTPS dan izinkan akses kamera di browser. Jika aset tampilan tidak muncul, periksa koneksi internet karena beberapa aset dimuat dari CDN.

## Akun demo

Akun berikut tersedia pada database contoh; kata sandi semua akun adalah `12345`.

| Peran | Halaman masuk | Email |
| --- | --- | --- |
| Tenant Kantin Asri 2 | `/tenant-admin/login` | `asri@kantin.id` |
| Tenant Tahu Telor | `/tenant-admin/login` | `tahu@kantin.id` |
| Tenant Warung Banjar Bu AJI | `/tenant-admin/login` | `banjar@kantin.id` |
| Tenant Kedai Bu Mumun | `/tenant-admin/login` | `mumun@kantin.id` |
| Tenant Tabuah Rendang | `/tenant-admin/login` | `rendang@kantin.id` |
| Kasir Pusat | `/kasir/login` | `kasir.pusat@kantin.id` |

Pembeli tidak perlu masuk menggunakan akun.

## Fitur frontend

### Pembeli

- Alur awal untuk scan QR meja atau memasukkan nomor meja secara manual.
- Menelusuri tenant, melihat status buka/tutup, mencari tenant/menu, dan memfilter kategori makanan/minuman.
- Melihat menu tenant, memilih jumlah, menambahkan catatan pesanan, serta mengelola keranjang.
- Melihat subtotal dan biaya layanan, melanjutkan ke halaman QRIS, lalu melihat konfirmasi/detail pesanan.
- Scan kamera membutuhkan izin kamera browser dan berjalan pada `localhost` atau HTTPS.

### Admin tenant

- Dashboard ringkasan pesanan, menu aktif, pemasukan, dan status toko; status buka/tutup dapat diubah.
- Melihat daftar serta detail pesanan, lalu menerima/menolak pesanan atau memperbarui status hingga selesai.
- Mencari menu, menambahkan menu beserta foto, serta mengatur ketersediaannya.

### Kasir

- Dashboard ringkasan pemasukan dan transaksi.
- Mencari transaksi hari ini, melihat detail transaksi, dan membuka laporan pemasukan per tenant.
- Laporan memisahkan pemasukan berdasarkan metode QRIS dan tunai.

Antarmuka dirancang responsif untuk ponsel dan desktop. Alur QRIS pada proyek ini adalah simulasi: tombol konfirmasi membuat pesanan ditandai lunas, dan belum terhubung ke payment gateway untuk memverifikasi pembayaran sungguhan.

## Catatan data

- `smartkantin.sql` berisi dump database untuk menyiapkan data contoh.
- `php artisan migrate:fresh --seed` menghapus tabel/data yang ada, lalu membuat ulang tabel dan mengisi data contoh. Gunakan hanya jika memang ingin mereset database lokal yang tidak berisi data penting.
- Jika foto yang diunggah tenant tidak dapat diakses, jalankan `php artisan storage:link` satu kali.
