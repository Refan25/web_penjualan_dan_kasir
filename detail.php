<?php
require "fungsi.php";

// ambil id dari URL
$id = $_GET["id_barang"];

// query data barang sesuai id
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id")[0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Detail Barang</h2>

    <table class="table table-bordered table-striped w-50">
        <tr>
            <th>ID Barang</th>
            <td><?= htmlspecialchars($barang["id_barang"]); ?></td>
        </tr>
        <tr>
            <th>Nama Barang</th>
            <td><?= htmlspecialchars($barang["nama_barang"]); ?></td>
        </tr>
        <tr>
            <th>Stok</th>
            <td><?= htmlspecialchars($barang["stok"]); ?></td>
        </tr>
        <tr>
            <th>Harga</th>
            <td><?= htmlspecialchars($barang["harga"]); ?></td>
        </tr>
    </table>

    <div class="mt-3 d-flex gap-2">
        <a href="edit.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-secondary btn-sm">Edit</a>
        <a href="hapus.php?id_barang=<?= $barang['id_barang']; ?>" onclick="return confirm('Yakin ingin menghapus barang ini?');" class="btn btn-secondary btn-sm">Hapus</a>
        <a href="tambah_stok.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-primary btn-sm">Tambah Stok</a>
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
