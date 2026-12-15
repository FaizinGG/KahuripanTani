<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nama Aplikasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini adalah nama aplikasi yang akan digunakan saat framework
    | menampilkan nama aplikasi pada notifikasi atau elemen antarmuka lainnya.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Lingkungan Aplikasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan lingkungan tempat aplikasi berjalan. Pengaturan ini
    | dapat memengaruhi konfigurasi layanan yang digunakan aplikasi. Atur nilai
    | ini di berkas ".env".
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Mode Diagnostik Aplikasi
    |--------------------------------------------------------------------------
    |
    | Saat mode diagnostik aktif, pesan kesalahan terperinci beserta jejak
    | pemanggilan akan ditampilkan. Jika dinonaktifkan, aplikasi hanya
    | menampilkan halaman kesalahan umum.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL Aplikasi
    |--------------------------------------------------------------------------
    |
    | URL ini digunakan konsol untuk membuat alamat dengan benar saat
    | menjalankan perintah Artisan. Atur ke alamat utama aplikasi agar dapat
    | digunakan oleh perintah Artisan.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu Aplikasi
    |--------------------------------------------------------------------------
    |
    | Tentukan zona waktu bawaan aplikasi yang akan digunakan oleh fungsi
    | tanggal dan waktu PHP. Secara bawaan, zona waktunya adalah "UTC".
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Bahasa Aplikasi
    |--------------------------------------------------------------------------
    |
    | Bahasa aplikasi menentukan bahasa bawaan yang digunakan oleh fitur
    | penerjemahan Laravel. Nilai ini dapat diatur ke bahasa yang memiliki
    | berkas terjemahan.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Kunci Enkripsi
    |--------------------------------------------------------------------------
    |
    | Kunci ini digunakan oleh layanan enkripsi Laravel. Atur dengan rangkaian
    | acak sepanjang 32 karakter agar data terenkripsi tetap aman. Lakukan
    | sebelum aplikasi diterapkan.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Penggerak Mode Pemeliharaan
    |--------------------------------------------------------------------------
    |
    | Pengaturan ini menentukan cara Laravel mengelola mode pemeliharaan.
    | Penggerak "cache" memungkinkan mode ini dikendalikan dari beberapa
    | mesin.
    |
    | Pilihan: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
