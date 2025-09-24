<?php
$conn = mysqli_connect("localhost", "root", "", "barang");
$id = $_GET["id_barang"];

$query = "DELETE FROM barang WHERE id_barang = '$id'";
mysqli_query($conn, $query);
header("Location: index.php");
exit;


?>