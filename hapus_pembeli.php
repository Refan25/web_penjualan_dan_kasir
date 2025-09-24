<?php
require "fungsi.php";

$id = $_GET["id_pembeli"];

if (hapus_pembeli($id) > 0) {
    echo "
    <script>
        alert('Data pembeli berhasil dihapus');
        document.location.href = 'data_pembeli.php';
    </script>";
} else {
    echo "
    <script>
        alert('Data pembeli gagal dihapus');
        document.location.href = 'data_pembeli.php';
    </script>";
}
?>
