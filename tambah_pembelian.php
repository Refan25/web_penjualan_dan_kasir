<?php
require "fungsi.php";

// Ambil data pembeli dan barang untuk dropdown
$pembeli = tampil("SELECT * FROM pembeli");
$barang = tampil("SELECT * FROM barang");

if (isset($_POST["tambah"])) {
    if (tambah_pembelian($_POST) > 0) {
        echo "<script>
                alert('Pembelian berhasil ditambahkan');
                window.location.href='data_pembelian.php';
              </script>";
    } else {
        echo "<script>
                alert('Pembelian gagal ditambahkan');
                window.location.href='tambah_pembelian.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pembelian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Tambah Pembelian</h2>

    <form method="post" class="w-50">
        <div class="mb-3">
            <label class="form-label">Pilih Pembeli</label>
            <select name="id_pembeli" class="form-select" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php foreach ($pembeli as $p): ?>
                    <option value="<?= $p['id_pembeli']; ?>"><?= htmlspecialchars($p['nama']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Pilih Barang</label>
            <select name="id_barang" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id_barang']; ?>"><?= htmlspecialchars($b['nama_barang']) . " (Stok: " . $b['stok'] . ")"; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Beli</label>
            <input type="number" name="jml_beli" class="form-control" min="1" required>
        </div>

        <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
        <a href="data_pembelian.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
