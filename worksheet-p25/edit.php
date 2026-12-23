<?php
require 'db.php';
require 'helpers.php';
require 'csrf.php';
require 'mahasiswa_repo.php';

$id = (int) ($_GET['id'] ?? 0);
$mhs = mhs_cari($pdo, $id);
if (!$mhs) { http_response_code(404); exit('404: Data tidak ditemukan.'); }

$d = ['nama' => $mhs['nama'], 'nim' => $mhs['nim'], 'email' => $mhs['email']];
$galat = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST["csrf"] ?? null)) { http_response_code(403); exit('403: token CSRF tidak valid.'); }
    foreach ($d as $k => $_) $d[$k] = trim((string) ($_POST[$k] ?? ''));
    $galat = validasi_mhs($d);
    if (!$galat) {
        mhs_ubah($pdo, $id, $d);
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Edit Mahasiswa</title></head>
<body>
<h1>Edit Mahasiswa</h1>
<?php foreach ($galat as $g): ?><p style="color:red"><?= e($g) ?></p><?php endforeach ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <p>Nama: <input name="nama" value="<?= e($d['nama']) ?>"></p>
  <p>NIM: <input name="nim" value="<?= e($d['nim']) ?>"></p>
  <p>Email: <input name="email" value="<?= e($d['email']) ?>"></p>
  <button>Simpan</button> <a href="index.php">Batal</a>
</form>
</body>
</html>
