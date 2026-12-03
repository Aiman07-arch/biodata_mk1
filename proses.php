<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['nama']    = $_POST['nama'] ?? '';
    $_SESSION['matrik']  = $_POST['matrik'] ?? '';
    $_SESSION['kelas']   = $_POST['kelas'] ?? '';
    $_SESSION['umur']    = $_POST['umur'] ?? '';
    $_SESSION['jantina'] = $_POST['jantina'] ?? '';

    header("Location: papar.php");
    exit();
}

// Jika dibuka terus tanpa POST, kembali ke borang
header("Location: index.php");
exit();
