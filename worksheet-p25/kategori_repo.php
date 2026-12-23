<?php
function kategori_semua(PDO $pdo): array
{
    $st = $pdo->prepare('SELECT * FROM kategori_darurat ORDER BY id');
    $st->execute();
    return $st->fetchAll();
}

function kategori_cari(PDO $pdo, int $id): ?array
{
    $st = $pdo->prepare('SELECT * FROM kategori_darurat WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function kategori_tambah(PDO $pdo, array $d): void
{
    $st = $pdo->prepare('INSERT INTO kategori_darurat (nama_kategori, ikon, deskripsi) VALUES (?, ?, ?)');
    $st->execute([$d['nama_kategori'], $d['ikon'], $d['deskripsi']]);
}

function kategori_ubah(PDO $pdo, int $id, array $d): void
{
    $st = $pdo->prepare('UPDATE kategori_darurat SET nama_kategori = ?, ikon = ?, deskripsi = ? WHERE id = ?');
    $st->execute([$d['nama_kategori'], $d['ikon'], $d['deskripsi'], $id]);
}

function kategori_hapus(PDO $pdo, int $id): void
{
    $st = $pdo->prepare('DELETE FROM kategori_darurat WHERE id = ?');
    $st->execute([$id]);
}
