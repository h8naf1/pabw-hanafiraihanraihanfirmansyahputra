<?php
function mhs_semua(PDO $pdo): array
{
    $st = $pdo->prepare('SELECT * FROM mahasiswa ORDER BY id');
    $st->execute();
    return $st->fetchAll();
}

function mhs_cari(PDO $pdo, int $id): ?array
{
    $st = $pdo->prepare('SELECT * FROM mahasiswa WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function mhs_tambah(PDO $pdo, array $d): void
{
    $st = $pdo->prepare('INSERT INTO mahasiswa (nama, nim, email) VALUES (?, ?, ?)');
    $st->execute([$d['nama'], $d['nim'], $d['email']]);
}

function mhs_ubah(PDO $pdo, int $id, array $d): void
{
    $st = $pdo->prepare('UPDATE mahasiswa SET nama = ?, nim = ?, email = ? WHERE id = ?');
    $st->execute([$d['nama'], $d['nim'], $d['email'], $id]);
}

function mhs_hapus(PDO $pdo, int $id): void
{
    $st = $pdo->prepare('DELETE FROM mahasiswa WHERE id = ?');
    $st->execute([$id]);
}
