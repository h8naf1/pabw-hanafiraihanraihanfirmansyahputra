<?php
require_once "auth.php";
require_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dasbor - P24</title>
</head>
<body>
    <h2>Selamat datang, <?= e($_SESSION["user"]) ?>!</h2>
    <p>Anda berhasil login ke halaman dasbor.</p>

    <form method="post" action="logout.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button type="submit">Logout</button>
    </form>
</body>
</html>