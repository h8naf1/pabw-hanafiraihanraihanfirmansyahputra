<?php
require 'db.php';
require 'helpers.php';
require 'csrf.php';
require 'kategori_repo.php';
$daftar = kategori_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Kategori Darurat</title></head>
<body>
<h1>Kategori Darurat</h1>
<p><a href="kategori_tambah.php">Tambah kategori</a></p>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nama Kategori</th><th>Ikon</th><th>Deskripsi</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $m): ?>
  <tr>
    <td><?= e($m['id']) ?></td>
    <td><?= e($m['nama_kategori']) ?></td>
    <td><?= e($m['ikon']) ?></td>
    <td><?= e($m['deskripsi']) ?></td>
    <td>
      <a href="kategori_edit.php?id=<?= e($m['id']) ?>">Edit</a>
      <form method="post" action="kategori_hapus.php" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= e($m['id']) ?>">
        <button>Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach ?>
</table>
</body>
</html>
