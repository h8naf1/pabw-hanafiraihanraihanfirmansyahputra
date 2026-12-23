
<?php

require_once "helpers.php";

$nama = "";
$email = "";
$pesan = "";
$errors = [];
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak valid.";
    }

    if (empty($errors)) {
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak - P24</title>
</head>
<body>
    <h2>Form Kontak</h2>

    <form method="post" novalidate>
        <p>
            <label>Nama:
                <input type="text" name="nama" value="<?= e($nama) ?>">
            </label>
            <?php if (isset($errors["nama"])): ?>
                <span style="color: red;"><?= e($errors["nama"]) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Email:
                <input type="email" name="email" value="<?= e($email) ?>">
            </label>
            <?php if (isset($errors["email"])): ?>
                <span style="color: red;"><?= e($errors["email"]) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <label>Pesan:<br>
                <textarea name="pesan" rows="4" cols="40"><?= e($pesan) ?></textarea>
            </label>
        </p>

        <button type="submit">Kirim</button>
    </form>

    <?php if ($sukses): ?>
        <hr>
        <p style="color: green;"><strong>Pesan berhasil dikirim!</strong></p>
        <p>Nama: <?= e($nama) ?></p>
        <p>Email: <?= e($email) ?></p>
        <p>Pesan: <?= e($pesan) ?></p>
    <?php endif; ?>
</body>
</html>