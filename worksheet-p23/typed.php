<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float
{
    return $p * $l;
}

echo "Luas: " . luasPersegiPanjang(5, 2) . "<br>";

// Sengaja salah: teks dikirim ke parameter float, hasilnya TypeError.
echo luasPersegiPanjang(5, "2 meter");
