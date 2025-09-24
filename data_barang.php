<?php
session_start();
require "fungsi.php";

// Batasi role untuk halaman Barang
$allowed_roles = ['superadmin','admin','inventory'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<script>alert('Anda tidak punya akses ke Data Barang!'); window.location='home.php';</script>";
    exit;
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if (!empty($keyword)) {
    $barang = tampil("SELECT * FROM barang WHERE nama_barang LIKE '%$keyword%'");
} else {
    $barang = tampil("SELECT * FROM barang");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">Warung Madura</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="index.php">Home</a>
            <a class="btn btn-outline-secondary btn-sm" href="data_barang.php">Barang</a>
            <a class="btn btn-outline-secondary btn-sm" href="data_pembeli.php">Pembeli</a>
            <a class="btn btn-outline-secondary btn-sm <?= ($_SESSION['role']=='inventory' ? 'disabled opacity-50' : '') ?>" href="data_pembelian.php">Pembelian</a>
            <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Barang</h2>
        <?php if($_SESSION['role']=='superadmin' || $_SESSION['role']=='inventory'): ?>
            <a href="tambah_barang.php" class="btn btn-secondary btn-sm"><?= $_SESSION['role']=='inventory' ? 'Tambah Stok' : 'Tambah Barang' ?></a>
        <?php endif; ?>
    </div>

    <form class="row g-2 mb-4" method="get">
        <div class="col-auto">
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari barang..." value="<?= htmlspecialchars($keyword); ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if(!empty($barang)): $i=1; foreach($barang as $row): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>
                    <td><?= htmlspecialchars($row['harga']); ?></td>
                    <td>
                        <a href="detail_barang.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-secondary btn-sm">Detail</a>
                        <?php if($_SESSION['role']=='superadmin'): ?>
                            <a href="edit_barang.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="hapus_barang.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        <?php elseif($_SESSION['role']=='inventory'): ?>
                            <a href="tambah_stok.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">Tambah Stok</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center">Tidak ada data barang.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
