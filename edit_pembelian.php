<?php
require "fungsi.php";

// ambil id pembelian
$id_pembelian = $_GET['id_pembelian'];

// ambil data pembelian sesuai id
$pembelian = tampil("SELECT * FROM pembelian WHERE id_pembelian = $id_pembelian")[0];

// ambil data pembeli & barang
$pembeli = tampil("SELECT * FROM pembeli");
$barang = tampil("SELECT * FROM barang");

if (isset($_POST['ubah'])) {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jml_beli_baru = (int)$_POST['jml_beli'];

    // ambil stok lama pembelian
    $stok_lama = $pembelian['jml_beli'];
    $id_barang_lama = $pembelian['id_barang'];

    // ambil stok barang lama
    $barang_lama = tampil("SELECT * FROM barang WHERE id_barang = $id_barang_lama")[0];

    // hitung stok baru barang lama
    $stok_terupdate = $barang_lama['stok'] + $stok_lama;

    // update stok barang lama
    mysqli_query($conn, "UPDATE barang SET stok = $stok_terupdate WHERE id_barang = $id_barang_lama");

    // update stok barang baru
    $barang_baru = tampil("SELECT * FROM barang WHERE id_barang = $id_barang")[0];
    $stok_akhir = $barang_baru['stok'] - $jml_beli_baru;
    if ($stok_akhir < 0) {
        echo "<script>
                alert('Stok tidak cukup!');
                window.location.href='edit_pembelian.php?id_pembelian=$id_pembelian';
              </script>";
        exit;
    }
    mysqli_query($conn, "UPDATE barang SET stok = $stok_akhir WHERE id_barang = $id_barang");

    // update data pembelian
    $query = "UPDATE pembelian SET 
                id_pembeli = $id_pembeli, 
                id_barang = $id_barang, 
                jml_beli = $jml_beli_baru, 
                total = $jml_beli_baru * {$barang_baru['harga']}
              WHERE id_pembelian = $id_pembelian";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data pembelian berhasil diubah');
                window.location.href='data_pembelian.php';
              </script>";
    } else {
        echo "<script>
                alert('Data pembelian gagal diubah');
                window.location.href='data_pembelian.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pembelian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Edit Pembelian</h2>

    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Pembeli</label>
            <select name="id_pembeli" class="form-select" required>
                <?php foreach ($pembeli as $pb): ?>
                    <option value="<?= $pb['id_pembeli']; ?>" <?= $pb['id_pembeli'] == $pembelian['id_pembeli'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($pb['nama']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nama Barang</label>
            <select name="id_barang" class="form-select" required>
                <?php foreach ($barang as $brg): ?>
                    <option value="<?= $brg['id_barang']; ?>" <?= $brg['id_barang'] == $pembelian['id_barang'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($brg['nama_barang']); ?> - Rp<?= number_format($brg['harga'],0,',','.'); ?> (Stok: <?= $brg['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Jumlah Beli</label>
            <input type="number" name="jml_beli" class="form-control" min="1" value="<?= $pembelian['jml_beli']; ?>" required>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
            <a href="data_pembelian.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
