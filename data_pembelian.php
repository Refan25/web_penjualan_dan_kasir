<?php
session_start();
require "fungsi.php";

// Batasi role: superadmin & admin bisa lihat pembelian
$allowed_roles = ['superadmin','admin'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    echo "<script>alert('Anda tidak punya akses ke Data Pembelian!'); window.location='home.php';</script>";
    exit;
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if (!empty($keyword)) {
    $pembelian = tampil("
        SELECT pembelian.*, pembeli.nama AS nama_pembeli, barang.nama_barang, barang.stok
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
        WHERE pembeli.nama LIKE '%$keyword%' OR barang.nama_barang LIKE '%$keyword%'
    ");
} else {
    $pembelian = tampil("
        SELECT pembelian.*, pembeli.nama AS nama_pembeli, barang.nama_barang, barang.stok
        FROM pembelian
        JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
        JOIN barang ON pembelian.id_barang = barang.id_barang
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pembelian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="home.php">Warung Madura</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="home.php">Home</a>
            <a class="btn btn-outline-secondary btn-sm" href="data_barang.php">Barang</a>
            <a class="btn btn-outline-secondary btn-sm" href="data_pembeli.php">Pembeli</a>
            <a class="btn btn-outline-secondary btn-sm active" href="data_pembelian.php">Pembelian</a>
            <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Pembelian</h2>
        <?php if($_SESSION['role']=='superadmin'): ?>
            <a href="tambah_pembelian.php" class="btn btn-secondary btn-sm">Tambah Pembelian</a>
        <?php endif; ?>
    </div>

    <form class="row g-2 mb-4" method="get">
        <div class="col-auto">
            <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari pembeli / barang..." value="<?= htmlspecialchars($keyword); ?>">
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
                    <th>Nama Pembeli</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Jumlah Beli</th>
                    <th>Total</th>
                    <th>Tanggal Pembelian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($pembelian)): $i=1; foreach($pembelian as $row): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['nama_pembeli']); ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?= htmlspecialchars($row['stok']); ?></td>
                        <td><?= htmlspecialchars($row['jml_beli']); ?></td>
                        <td>Rp<?= number_format($row['total'],0,',','.'); ?></td>
                        <td><?= htmlspecialchars($row['tgl_pembelian']); ?></td>
                        <td>
                            <a href="detail_pembelian.php?id_pembelian=<?= $row['id_pembelian']; ?>" class="btn btn-secondary btn-sm">Detail</a>
                            <?php if($_SESSION['role']=='superadmin'): ?>
                                <a href="edit_pembelian.php?id_pembelian=<?= $row['id_pembelian']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="hapus_pembelian.php?id_pembelian=<?= $row['id_pembelian']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="8" class="text-center">Tidak ada data pembelian.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
