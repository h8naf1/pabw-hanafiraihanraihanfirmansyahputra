<?php
$config = parse_ini_file(__DIR__ . "/.env", false, INI_SCANNER_RAW);

if ($config === false) {
    die("Berkas .env tidak bisa dibaca.");
}

return $config;
