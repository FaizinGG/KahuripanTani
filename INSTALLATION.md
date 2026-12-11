# Panduan Instalasi

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer
- Node.js 20.19+ atau 22.12+ dan npm
- MySQL

## 1. Pasang dependensi

Dari folder proyek, jalankan:

```bash
composer install
npm install
```

## 2. Siapkan konfigurasi dan database

Salin `.env.example` menjadi `.env`, lalu buat application key.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

macOS/Linux:

```bash
cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `retailpos_db` (atau nama lain yang dipilih), lalu sesuaikan konfigurasi berikut di `.env`:

```env
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=retailpos_db
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan data contoh:

```bash
php artisan migrate --seed
```

Seeder membuat akun demo dan data contoh. Untuk login lokal:

| Peran | Email | Kata sandi |
|---|---|---|
| Owner | `owner@retailpos.local` | `password123` |
| Admin | `admin@retailpos.local` | `password123` |
| Kasir | `kasir1@retailpos.local` | `password123` |

Kredensial ini hanya untuk development/demo. Jangan seed akun demo atau menggunakan kata sandi bawaan di produksi.

## 3. Siapkan penyimpanan publik

Jalankan perintah berikut agar gambar QRIS yang diunggah dapat ditampilkan:

```bash
php artisan storage:link
```

## 4. Jalankan aplikasi

```bash
composer run dev
```

Perintah tersebut menjalankan server Laravel, worker antrean, log aplikasi, dan Vite. Buka `http://localhost:8000`.

Untuk menjalankan proses secara terpisah, buka beberapa terminal:

```bash
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

## 5. Absensi dan penggunaan

1. Masuk dengan akun yang dibuat atau akun demo.
2. Pilih **Absen Masuk** sebelum menggunakan menu aplikasi.
3. Sebelum mengakhiri sesi, pilih **Absen Pulang**, lalu **Keluar**.
4. Owner dan admin dapat login kembali pada hari yang sama setelah absen pulang.

Pengaturan gambar QRIS tersedia di **Manajemen → Pengaturan QRIS**. Akun karyawan dapat dikelola melalui **Manajemen** sesuai hak akses pengguna.

## Pembaruan aplikasi

Setelah mengambil versi terbaru, jalankan:

```bash
composer install
npm install
php artisan migrate
npm run build
```

Migrasi baru mencatat uang muka awal ke riwayat pembayaran piutang untuk transaksi lama yang total pembayarannya belum tercermin di riwayat. Migrasi menambah catatan pembayaran, tidak mengubah jumlah piutang maupun total dibayar.

## Perintah pengembangan dan pengujian

```bash
composer run test
npm run build
php artisan schedule:work
```

Gunakan `php artisan migrate:fresh --seed` hanya pada database development yang boleh dihapus. Perintah tersebut menghapus semua tabel dan data sebelum membuatnya kembali.

## Pemecahan masalah

- **Gagal terhubung ke MySQL:** pastikan layanan MySQL aktif, database sudah dibuat, dan kredensial pada `.env` benar.
- **Gambar QRIS tidak tampil:** pastikan `php artisan storage:link` sudah dijalankan dan file QRIS sudah diunggah melalui Pengaturan QRIS.
- **Halaman tidak ikut berubah setelah build:** muat ulang browser; pastikan `npm run build` selesai tanpa error.
- **Port sudah digunakan:** hentikan proses yang memakai port tersebut atau jalankan server pada port lain.
