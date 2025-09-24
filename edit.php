<?php
require "fungsi.php";

$id = $_GET['id_barang'];
$edit = tampil("SELECT * FROM barang WHERE id_barang = $id");

if(isset($_POST['ubah'])){
    if(edit($_POST) > 0){ 
        echo "<script>
                alert('Data berhasil diubah');
                document.location.href='index.php';
              </script>";
    } else { 
        echo "<script>
                alert('Data gagal diubah');
                document.location.href='index.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Edit Barang</h2>

    <form action="" method="post" class="row g-3">
        <?php foreach ($edit as $rows): ?>
        <input type="hidden" name="id_barang" value="<?= $rows['id_barang'];?>">

        <div class="col-md-6">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="<?= htmlspecialchars($rows['nama_barang']); ?>" required>
        </div>

        <div class="col-md-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="<?= htmlspecialchars($rows['stok']); ?>" required>
        </div>

        <div class="col-md-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" value="<?= htmlspecialchars($rows['harga']); ?>" required>
        </div>
        <?php endforeach; ?>

        <div class="col-12">
            <button type="submit" name="ubah" class="btn btn-secondary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
