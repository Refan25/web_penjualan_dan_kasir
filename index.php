<?php
session_start();
require "fungsi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Batasi role yang boleh buka index.php
// Misalnya hanya superadmin, admin, kasir
$allowed_roles = ['superadmin','admin','kasir'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    echo "<script>alert('Akses ditolak!'); window.location='data_barang.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Warung Madura</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar (include agar konsisten) -->
<?php include "navbar.php"; ?>

<!-- Konten Utama -->
<div class="container py-5">
  <div class="text-center">
    <h1 class="fw-bold">Selamat Datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    <p class="lead">Anda login sebagai <span class="fw-semibold"><?= $_SESSION['role']; ?></span></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
