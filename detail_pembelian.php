<?php 
require "fungsi.php"; 

$id_pembelian = $_GET['id_pembelian'] ?? null;

if (!$id_pembelian) {
    echo "<script>
            alert('ID pembelian tidak ditemukan!');
            document.location.href='data_pembelian.php';
          </script>";
    exit;
}

$pembelian = tampil("
  SELECT pembelian.*, 
         barang.nama_barang, barang.harga, 
         pembeli.nama, pembeli.alamat, pembeli.no_hp
  FROM pembelian
  JOIN barang ON pembelian.id_barang = barang.id_barang
  JOIN pembeli ON pembelian.id_pembeli = pembeli.id_pembeli
  WHERE pembelian.id_pembelian = '$id_pembelian'
");

if (!$pembelian) {
    echo "<script>
            alert('Data tidak ditemukan!');
            document.location.href='data_pembelian.php';
          </script>";
    exit;
}

$data = $pembelian[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pembelian</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Detail Pembelian</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Barang</th>
                    <td><?= htmlspecialchars($data['nama_barang']); ?></td>
                </tr>
                <tr>
                    <th>Harga Satuan</th>
                    <td>Rp<?= number_format($data['harga'], 0, ',', '.'); ?></td>
                </tr>
                <tr>
                    <th>Jumlah Beli</th>
                    <td><?= $data['jml_beli']; ?></td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td><strong>Rp<?= number_format($data['total'], 0, ',', '.'); ?></strong></td>
                </tr>
                <tr>
                    <th>Nama Pembeli</th>
                    <td><?= htmlspecialchars($data['nama']); ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= htmlspecialchars($data['alamat']); ?></td>
                </tr>
                <tr>
                    <th>No. Telepon</th>
                    <td><?= htmlspecialchars($data['no_hp']); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Pembelian</th>
                    <td><?= htmlspecialchars($data['tgl_pembelian']); ?></td>
                </tr>
            </table>

            <div class="d-flex gap-2 mt-3">
                <a href="data_pembelian.php" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
