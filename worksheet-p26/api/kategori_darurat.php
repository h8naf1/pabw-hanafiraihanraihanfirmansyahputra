<?php
declare(strict_types=1);

require __DIR__ . "/../api_helpers.php";
require __DIR__ . "/../db.php";
require __DIR__ . "/../kategori_darurat_repo.php";

/** @var array $config */
/** @var PDO $pdo */

function validasi_kategori(array $d): array
{
    $err = [];
    if ($d["nama_kategori"] === "") {
        $err["nama_kategori"] = "Nama kategori wajib diisi.";
    } elseif (mb_strlen($d["nama_kategori"]) > 80) {
        $err["nama_kategori"] = "Nama kategori maksimal 80 karakter.";
    }

    if ($d["ikon"] === "") {
        $err["ikon"] = "Ikon wajib diisi.";
    } elseif (mb_strlen($d["ikon"]) > 100) {
        $err["ikon"] = "Ikon maksimal 100 karakter.";
    }

    if ($d["deskripsi"] === "") {
        $err["deskripsi"] = "Deskripsi wajib diisi.";
    }
    return $err;
}

function isian_kategori(): array
{
    $data = baca_json();
    $isi = [];
    foreach (["nama_kategori", "ikon", "deskripsi"] as $k) {
        $isi[$k] = is_string($data[$k] ?? null) ? trim($data[$k]) : "";
    }

    $errors = validasi_kategori($isi);
    if ($errors !== []) {
        kirim_json(["error" => "Validasi gagal", "rinci" => $errors], 422);
    }
    return $isi;
}

$metode = $_SERVER["REQUEST_METHOD"];
$peran = peran_dari_token($config);
if ($metode !== "GET" && $peran !== "admin") {
    kirim_json(["error" => "Peran Anda hanya boleh membaca"], 403);
}

$id = null;
if (isset($_GET["id"])) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
    if ($id === false) {
        kirim_json(["error" => "id harus bilangan bulat"], 400);
    }
}

$item = null;
if ($id !== null) {
    $item = kat_cari($pdo, $id);
    if ($item === null) {
        kirim_json(["error" => "Data tidak ditemukan"], 404);
    }
}

switch ($metode) {
    case "GET":
        kirim_json(["data" => $item ?? kat_semua($pdo)]);

    case "POST":
        $isi = isian_kategori();
        $baru = kat_tambah($pdo, $isi);
        header("Location: kategori_darurat.php?id=$baru");
        kirim_json(["data" => kat_cari($pdo, $baru)], 201);

    default:
        header("Allow: GET, POST");
        kirim_json(["error" => "Metode tidak didukung"], 405);
}