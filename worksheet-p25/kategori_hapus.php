<?php
require 'db.php';
require 'helpers.php';
require 'csrf.php';
require 'kategori_repo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST["csrf"] ?? null)) {
    http_response_code(403);
    exit('403: Akses ditolak.');
}
kategori_hapus($pdo, (int) ($_POST['id'] ?? 0));
redirect('kategori_index.php');
