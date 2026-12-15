<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Periksa apakah aplikasi sedang dalam mode pemeliharaan.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Muat otomatis kelas dan dependensi Composer.
require __DIR__.'/../vendor/autoload.php';

// Siapkan aplikasi Laravel dan tangani permintaan.
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
