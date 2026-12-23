<?php
require 'db.php';
require 'helpers.php';
require 'csrf.php';
require 'kategori_repo.php';

$id = (int) ($_GET['id'] ?? 0);
$kat = kategori_cari($pdo, $id);
if (!$kat) { http_response_code(404); exit('404: Data tidak ditemukan.'); }

$d = ['nama_kategori' => $kat['nama_kategori'], 'ikon' => $kat['ikon'], 'deskripsi' => $kat['deskripsi']];
$galat = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST["csrf"] ?? null)) { http_response_code(403); exit('403: token CSRF tidak valid.'); }
    foreach ($d as $k => $_) $d[$k] = trim((string) ($_POST[$k] ?? ''));
    $galat = validasi_kategori($d);
    if (!$galat) {
        try {
            kategori_ubah($pdo, $id, $d);
            redirect('kategori_index.php');
        } catch (PDOException $ex) {
            // 23000 = melanggar UNIQUE, artinya nama sudah dipakai
            if ($ex->getCode() !== '23000') throw $ex;
            $galat[] = 'Nama kategori sudah ada.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Edit Kategori</title></head>
<body>
<h1>Edit Kategori</h1>
<?php foreach ($galat as $g): ?><p style="color:red"><?= e($g) ?></p><?php endforeach ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <p>Nama kategori: <input name="nama_kategori" value="<?= e($d['nama_kategori']) ?>"></p>
  <p>Ikon: <input name="ikon" value="<?= e($d['ikon']) ?>"></p>
  <p>Deskripsi: <input name="deskripsi" value="<?= e($d['deskripsi']) ?>"></p>
  <button>Simpan</button> <a href="kategori_index.php">Batal</a>
</form>
</body>
</html>
