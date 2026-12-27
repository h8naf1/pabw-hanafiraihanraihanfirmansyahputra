<?php
declare(strict_types=1);

function kat_semua(PDO $pdo): array
{
    $st = $pdo->query(
        "SELECT id, nama_kategori, ikon, deskripsi, created_at, updated_at
         FROM kategori_darurat
         ORDER BY id ASC"
    );
    return $st->fetchAll();
}

function kat_cari(PDO $pdo, int $id): ?array
{
    $st = $pdo->prepare(
        "SELECT id, nama_kategori, ikon, deskripsi, created_at, updated_at
         FROM kategori_darurat
         WHERE id = :id"
    );
    $st->execute([":id" => $id]);
    $row = $st->fetch();
    return $row ?: null;
}

function kat_tambah(PDO $pdo, array $d): int
{
    $st = $pdo->prepare(
        "INSERT INTO kategori_darurat (nama_kategori, ikon, deskripsi)
         VALUES (:nama_kategori, :ikon, :deskripsi)"
    );
    $st->execute([
        ":nama_kategori" => $d["nama_kategori"],
        ":ikon"          => $d["ikon"],
        ":deskripsi"     => $d["deskripsi"],
    ]);
    return (int) $pdo->lastInsertId();
}