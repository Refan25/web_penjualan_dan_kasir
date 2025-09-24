<?php
require "fungsi.php";

// Ambil id_barang dari URL
$id_barang = $_GET['id_barang'];

// Ambil data barang sesuai id_barang
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

if (isset($_POST['tambah_stok'])) {
    $stok_tambah = (int)$_POST['stok_tambah'];

    if (tambah_stok($id_barang, $stok_tambah) > 0) {
        echo "<script>
                alert('Stok berhasil ditambahkan');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Stok gagal ditambahkan');
                window.location.href='tambah_stok.php?id_barang=$id_barang';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Stok Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Tambah Stok Barang</h2>

    <form action="" method="post" class="w-50">
        <!-- Nama barang tampil readonly -->
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) . ' (Stok: ' . $barang['stok'] . ')' ?>" readonly>
        </div>

        <!-- Input jumlah stok tambahan -->
        <div class="mb-3">
            <label for="stok_tambah" class="form-label">Jumlah Stok Tambahan</label>
            <input type="number" name="stok_tambah" id="stok_tambah" class="form-control" min="1" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="tambah_stok" class="btn btn-success">Tambah Stok</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
