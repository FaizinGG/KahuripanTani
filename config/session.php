<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Penggerak Sesi Bawaan
    |--------------------------------------------------------------------------
    |
    | Opsi ini menentukan penggerak sesi bawaan untuk permintaan yang masuk.
    | Laravel mendukung beberapa cara penyimpanan data sesi. Penyimpanan basis
    | data merupakan pilihan bawaan yang sesuai untuk banyak aplikasi.
    |
    | Pilihan: "file", "cookie", "database", "memcached",
    |            "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Masa Berlaku Sesi
    |--------------------------------------------------------------------------
    |
    | Tentukan berapa menit sesi boleh tidak aktif sebelum kedaluwarsa. Agar
    | sesi langsung berakhir saat peramban ditutup, aktifkan pengaturan
    | expire_on_close.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Enkripsi Sesi
    |--------------------------------------------------------------------------
    |
    | Aktifkan opsi ini untuk mengenkripsi seluruh data sesi sebelum disimpan.
    | Laravel akan menangani proses enkripsi secara otomatis dan sesi tetap
    | dapat digunakan seperti biasa.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Lokasi Berkas Sesi
    |--------------------------------------------------------------------------
    |
    | Jika menggunakan penggerak sesi "file", data sesi disimpan sebagai
    | berkas. Lokasi penyimpanan bawaan ditentukan di sini dan dapat diubah
    | sesuai kebutuhan.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Koneksi Basis Data Sesi
    |--------------------------------------------------------------------------
    |
    | Jika menggunakan penggerak sesi "database" atau "redis", tentukan
    | koneksi untuk mengelola sesi. Koneksi tersebut harus tersedia pada
    | pengaturan basis data.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabel Sesi
    |--------------------------------------------------------------------------
    |
    | Jika menggunakan penggerak sesi "database", tentukan tabel untuk
    | menyimpan sesi. Tabel bawaan sudah disediakan dan dapat diganti bila
    | diperlukan.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Singgahan Sesi
    |--------------------------------------------------------------------------
    |
    | Jika sesi menggunakan penyimpanan berbasis singgahan, tentukan tempat
    | menyimpan data sesi di antara permintaan. Nilainya harus sesuai dengan
    | salah satu penyimpanan singgahan yang tersedia.
    |
    | Berlaku untuk: "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Peluang Pembersihan Sesi
    |--------------------------------------------------------------------------
    |
    | Beberapa penggerak sesi perlu membersihkan data lama secara berkala.
    | Nilai berikut menentukan peluang pembersihan pada setiap permintaan.
    | Secara bawaan, peluangnya adalah 2 dari 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nama Kuki Sesi
    |--------------------------------------------------------------------------
    |
    | Ubah nama kuki sesi yang dibuat framework di sini. Biasanya nilai ini
    | tidak perlu diubah karena tidak memberikan peningkatan keamanan yang
    | berarti.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Jalur Kuki Sesi
    |--------------------------------------------------------------------------
    |
    | Jalur kuki sesi menentukan lokasi aplikasi yang dapat menerima kuki.
    | Biasanya jalur ini adalah jalur utama aplikasi, tetapi dapat diubah
    | bila diperlukan.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Domain Kuki Sesi
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan domain dan subdomain yang dapat menerima kuki sesi.
    | Secara bawaan, kuki tersedia pada domain utama tanpa subdomain. Biasanya
    | nilai ini tidak perlu diubah.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Kuki Khusus HTTPS
    |--------------------------------------------------------------------------
    |
    | Jika opsi ini diaktifkan, kuki sesi hanya dikirim ke server melalui
    | koneksi HTTPS. Dengan begitu, kuki tidak dikirim melalui koneksi yang
    | tidak aman.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Hanya Dapat Diakses Melalui HTTP
    |--------------------------------------------------------------------------
    |
    | Jika diaktifkan, JavaScript tidak dapat membaca nilai kuki dan kuki
    | hanya dapat diakses melalui protokol HTTP. Sebaiknya opsi ini tetap
    | diaktifkan.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Kuki Lintas Situs
    |--------------------------------------------------------------------------
    |
    | Opsi ini mengatur perilaku kuki saat permintaan lintas situs terjadi
    | dan dapat membantu mengurangi serangan CSRF. Secara bawaan, nilainya
    | adalah "lax" agar permintaan lintas situs yang aman tetap diizinkan.
    |
    | Lihat: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#samesitesamesite-value
    |
    | Pilihan: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Kuki Terpartisi
    |--------------------------------------------------------------------------
    |
    | Jika diaktifkan, kuki akan dikaitkan dengan situs tingkat atas saat
    | digunakan lintas situs. Peramban menerima kuki terpartisi jika atribut
    | "secure" aktif dan Same-Site diatur ke "none".
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

    /*
    |--------------------------------------------------------------------------
    | Serialisasi Sesi
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan cara data sesi diserialisasi. Secara bawaan,
    | formatnya adalah JSON. Format "php" memungkinkan objek PHP disimpan
    | dalam sesi, tetapi dapat membuka risiko serangan serialisasi berantai
    | jika APP_KEY bocor.
    |
    | Pilihan: "json", "php"
    |
    */

    'serialization' => 'json',

];
