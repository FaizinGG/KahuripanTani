# Kahuripan Tani POS

Aplikasi kasir dan administrasi retail berbasis web untuk mengelola penjualan, persediaan, pelanggan, piutang, absensi, dan karyawan.

## Fitur

- POS dengan beberapa tipe harga, diskon, dan pembayaran QRIS
- Manajemen produk, kategori, supplier, stok, dan stok opname
- Pelanggan, membership, dan laporan
- Piutang dengan pembayaran per barang, uang muka, riwayat pembayaran, dan sisa tagihan
- Absensi masuk sebelum menggunakan fitur dan absensi pulang sebelum keluar
- Manajemen akun karyawan serta akses berdasarkan peran
- Pengaturan QRIS dari halaman Manajemen

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | React 18, Vite 7, Tailwind CSS 3 |
| Database | MySQL |
| API | RESTful, Laravel Sanctum |
| Otorisasi | Spatie Laravel Permission |

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer
- Node.js 20.19+ atau 22.12+ dan npm
- MySQL

## Instalasi Cepat

Lihat [Panduan Instalasi](./INSTALLATION.md) untuk langkah lengkap. Ringkasnya:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
composer run dev
```

Buat database sesuai konfigurasi `.env` sebelum menjalankan migrasi. Pada Windows PowerShell, gunakan `Copy-Item .env.example .env` sebagai pengganti `cp`.

Untuk login lokal setelah menjalankan seeder:

| Peran | Email | Kata sandi |
|---|---|---|
| Owner | `owner@retailpos.local` | `password123` |
| Admin | `admin@retailpos.local` | `password123` |
| Kasir | `kasir1@retailpos.local` | `password123` |

Akun tersebut hanya untuk development/demo. Jangan gunakan kredensial bawaan di produksi.

## Alur Absensi

Setelah login, lakukan **Absen Masuk** sebelum membuka fitur aplikasi. Gunakan **Absen Pulang** sebelum keluar; setelah absensi pulang tercatat, pilih **Keluar** untuk mengakhiri sesi. Owner dan admin dapat login kembali pada hari yang sama setelah absen pulang.

## Menjalankan dan Menguji

```bash
composer run dev
composer run test
npm run build
```

`composer run dev` menjalankan server Laravel, worker antrean, log, dan Vite. Aplikasi tersedia di `http://localhost:8000`.

## Dokumentasi

- [Panduan Instalasi](./INSTALLATION.md)
- [Skema Database](./DATABASE_SCHEMA.md)
