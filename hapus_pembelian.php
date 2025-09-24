<?php
require "fungsi.php";

// ambil id pembelian dari URL
$id_pembelian = $_GET['id_pembelian'];

// ambil data pembelian
$pembelian = tampil("SELECT * FROM pembelian WHERE id_pembelian = $id_pembelian")[0];

// ambil data barang
$barang = tampil("SELECT * FROM barang WHERE id_barang = {$pembelian['id_barang']}")[0];

// kembalikan stok barang
$stok_baru = $barang['stok'] + $pembelian['jml_beli'];
mysqli_query($conn, "UPDATE barang SET stok = $stok_baru WHERE id_barang = {$pembelian['id_barang']}");

// hapus pembelian
if (mysqli_query($conn, "DELETE FROM pembelian WHERE id_pembelian = $id_pembelian")) {
    echo "<script>
            alert('Data pembelian berhasil dihapus');
            window.location.href='data_pembelian.php';
          </script>";
} else {
    echo "<script>
            alert('Data pembelian gagal dihapus');
            window.location.href='data_pembelian.php';
          </script>";
}
?>
