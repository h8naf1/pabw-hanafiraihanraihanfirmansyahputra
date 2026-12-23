<?php
require 'db.php';
require 'helpers.php';
require 'csrf.php';
require 'mahasiswa_repo.php';
$daftar = mhs_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Daftar Mahasiswa</title></head>
<body>
<h1>Daftar Mahasiswa</h1>
<p><a href="tambah.php">Tambah mahasiswa</a></p>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nama</th><th>NIM</th><th>Email</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $m): ?>
  <tr>
    <td><?= e($m['id']) ?></td>
    <td><?= e($m['nama']) ?></td>
    <td><?= e($m['nim']) ?></td>
    <td><?= e($m['email']) ?></td>
    <td>
      <a href="edit.php?id=<?= e($m['id']) ?>">Edit</a>
      <form method="post" action="hapus.php" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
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
