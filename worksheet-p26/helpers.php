<?php
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function validasi_mhs(array $d): array
{
    $errors = [];
    if ($d["nama"] === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($d["nama"]) > 50) {
        $errors["nama"] = "Nama maksimal 50 karakter.";
    }
    if (!preg_match('/^\d{8}$/D', $d["nim"])) {
        $errors["nim"] = "NIM harus 8 digit.";
    }
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL) || strlen($d["email"]) > 50) {
        $errors["email"] = "Format email tidak valid.";
    }
    return $errors;
}

function validasi_kategori(array $d): array
{
    $errors = [];
    if ($d["nama_kategori"] === "" || mb_strlen($d["nama_kategori"]) > 80) {
        $errors["nama_kategori"] = "Nama kategori wajib diisi, maksimal 80 karakter.";
    }
    if ($d["ikon"] === "" || mb_strlen($d["ikon"]) > 100) {
        $errors["ikon"] = "Ikon wajib diisi, maksimal 100 karakter.";
    }
    if ($d["deskripsi"] === "") {
        $errors["deskripsi"] = "Deskripsi wajib diisi.";
    }
    return $errors;
}
