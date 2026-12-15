<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Berkas Bawaan
    |--------------------------------------------------------------------------
    |
    | Tentukan penyimpanan berkas bawaan yang digunakan framework. Aplikasi
    | dapat memakai penyimpanan "local" maupun berbagai penyimpanan awan.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Jenis Penyimpanan Berkas
    |--------------------------------------------------------------------------
    |
    | Atur sebanyak mungkin penyimpanan berkas yang diperlukan. Beberapa
    | penyimpanan juga dapat memakai penggerak yang sama. Contoh pengaturan
    | untuk sebagian besar penggerak tersedia di sini.
    |
    | Pilihan: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tautan Simbolis
    |--------------------------------------------------------------------------
    |
    | Atur tautan simbolis yang dibuat saat perintah Artisan `storage:link`
    | dijalankan. Kunci larik berisi lokasi tautan, sedangkan nilainya berisi
    | tujuan tautan.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
