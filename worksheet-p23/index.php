<?php
$config = require __DIR__ . "/config.php";
?>
<h1><?= htmlspecialchars($config["APP_NAME"]) ?></h1>
<p>Mode: <?= htmlspecialchars($config["APP_ENV"]) ?></p>
<p>Database: <?= htmlspecialchars($config["DB_NAME"]) ?></p>
