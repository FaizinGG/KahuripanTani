<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Bawaan Autentikasi
    |--------------------------------------------------------------------------
    |
    | Opsi ini menentukan mekanisme autentikasi dan pengelola pengaturan ulang
    | kata sandi yang digunakan aplikasi. Nilai bawaan ini cocok untuk sebagian
    | besar aplikasi, tetapi dapat disesuaikan bila diperlukan.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Mekanisme Autentikasi
    |--------------------------------------------------------------------------
    |
    | Tentukan mekanisme autentikasi yang digunakan aplikasi. Pengaturan
    | bawaan menggunakan penyimpanan sesi dan penyedia pengguna Eloquent.
    |
    | Setiap mekanisme autentikasi memiliki penyedia pengguna yang menentukan
    | cara mengambil data pengguna dari basis data atau penyimpanan lain.
    | Biasanya, aplikasi menggunakan Eloquent.
    |
    | Pilihan: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Penyedia Pengguna
    |--------------------------------------------------------------------------
    |
    | Setiap mekanisme autentikasi memiliki penyedia pengguna yang menentukan
    | cara mengambil data pengguna dari basis data atau penyimpanan lain.
    | Biasanya, aplikasi menggunakan Eloquent.
    |
    | Jika aplikasi memiliki beberapa tabel atau model pengguna, atur penyedia
    | terpisah untuk masing-masing. Penyedia tersebut dapat dipasangkan dengan
    | mekanisme autentikasi tambahan.
    |
    | Pilihan: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Ulang Kata Sandi
    |--------------------------------------------------------------------------
    |
    | Opsi ini mengatur fitur pengaturan ulang kata sandi Laravel, termasuk
    | tabel untuk menyimpan token dan penyedia yang digunakan untuk mengambil
    | data pengguna.
    |
    | Masa berlaku menentukan berapa menit token pengaturan ulang dapat
    | digunakan. Masa berlaku yang singkat membantu mengurangi risiko token
    | ditebak. Sesuaikan nilainya bila diperlukan.
    |
    | Jeda menentukan berapa detik pengguna harus menunggu sebelum membuat
    | token pengaturan ulang berikutnya. Pengaturan ini mencegah pembuatan
    | token secara berlebihan dalam waktu singkat.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Konfirmasi Kata Sandi
    |--------------------------------------------------------------------------
    |
    | Tentukan berapa detik jendela konfirmasi kata sandi tetap berlaku sebelum
    | pengguna diminta memasukkan ulang kata sandi. Secara bawaan, batas waktu
    | konfirmasi adalah tiga jam.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
