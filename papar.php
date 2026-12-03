<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata</title>
</head>
<body>
    <h2>Biodata Pelajar</h2>
    <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['nama'] ?? '-') ?></p>
    <p><strong>No Matrik:</strong> <?= htmlspecialchars($_SESSION['matrik'] ?? '-') ?></p>
    <p><strong>Kelas:</strong> <?= htmlspecialchars($_SESSION['kelas'] ?? '-') ?></p>
    <p><strong>Umur:</strong> <?= htmlspecialchars($_SESSION['umur'] ?? '-') ?></p>
    <p><strong>Jantina:</strong> <?= htmlspecialchars($_SESSION['jantina'] ?? '-') ?></p>
    <a href="index.php">Kembali</a>
</body>
</html>
