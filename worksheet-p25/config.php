<?php
// Membaca .env menjadi array konfigurasi
$config = [];
foreach (file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
    $baris = trim($baris);
    if ($baris === '' || $baris[0] === '#' || !str_contains($baris, '=')) continue;
    [$kunci, $nilai] = explode('=', $baris, 2);
    $config[trim($kunci)] = trim($nilai);
}
ini_set('display_errors', ($config['APP_ENV'] ?? '') === 'development' ? '1' : '0');
