<?php
require "fungsi.php";

if (isset($_POST["tambah"])) {
    if (tambah_pembeli($_POST) > 0) {
        echo "<script>
                alert('Data pembeli berhasil ditambahkan');
                document.location.href = 'data_pembeli.php';
              </script>";
    } else {
        echo "<script>
                alert('Data pembeli gagal ditambahkan');
                document.location.href = 'data_pembeli.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pembeli</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Tambah Data Pembeli</h2>

    <form action="" method="post" class="row g-3">

        <div class="col-md-6">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" id="nama" name="nama" class="form-control" required>
        </div>

        <div class="col-md-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="number" id="no_hp" name="no_hp" class="form-control" required>
        </div>

        <div class="col-md-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" id="alamat" name="alamat" class="form-control" required>
        </div>

        <div class="col-12">
            <button type="submit" name="tambah" class="btn btn-secondary">Simpan</button>
            <a href="data_pembeli.php" class="btn btn-secondary">Batal</a>
        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
