<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pengirim Pesan Bawaan
    |--------------------------------------------------------------------------
    |
    | Opsi ini menentukan pengirim bawaan untuk semua pesan, kecuali pengirim
    | lain ditentukan secara khusus. Pengirim tambahan dapat diatur di dalam
    | larik "mailers". Contoh untuk setiap jenis pengirim tersedia di bawah.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Pengirim Pesan
    |--------------------------------------------------------------------------
    |
    | Atur semua pengirim pesan yang digunakan aplikasi beserta pengaturannya.
    | Beberapa contoh telah disediakan dan pengirim lain dapat ditambahkan
    | sesuai kebutuhan.
    |
    | Laravel mendukung berbagai penggerak pengiriman pesan. Tentukan
    | penggerak yang digunakan oleh setiap pengirim di bawah ini, atau
    | tambahkan pengirim lain bila diperlukan.
    |
    | Pilihan: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Alamat Pengirim Umum
    |--------------------------------------------------------------------------
    |
    | Semua pesan dari aplikasi dapat menggunakan alamat pengirim yang sama.
    | Tentukan nama dan alamat yang akan digunakan untuk seluruh pesan.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];
