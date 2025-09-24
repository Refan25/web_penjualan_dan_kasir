<?php

$conn = mysqli_connect("localhost", "root", "", "barang");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// ===================== FUNGSI UMUM =====================
function tampil($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row; 
    }

    return $rows;
}

// ===================== BARANG =====================
function tambah($data) {
    global $conn;
    $nama= htmlspecialchars($data["nama_barang"]);
    $stok= htmlspecialchars($data["stok"]);
    $harga= htmlspecialchars($data["harga"]);

    $query =  "INSERT INTO barang (nama_barang, stok, harga) 
               VALUES ('$nama','$stok','$harga')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function edit($data){
    global $conn;
    $id = $data["id_barang"];
    $nama = htmlspecialchars($data["nama_barang"]);
    $stok = htmlspecialchars($data["stok"]);
    $harga = htmlspecialchars($data["harga"]);

    $query = "UPDATE barang SET 
                nama_barang = '$nama',
                stok = '$stok',
                harga = '$harga'
              WHERE id_barang = $id";

    mysqli_query($conn, $query);

    if(mysqli_error($conn)){
        echo "Error SQL: " . mysqli_error($conn);
        exit;
    }

    return mysqli_affected_rows($conn);
}

function tambah_stok($id_barang, $stok_tambah){
    global $conn;

    $barang = mysqli_query($conn, "SELECT stok FROM barang WHERE id_barang = $id_barang");
    $row = mysqli_fetch_assoc($barang);
    $stok_baru = $row['stok'] + $stok_tambah;

    mysqli_query($conn, "UPDATE barang SET stok = $stok_baru WHERE id_barang = $id_barang");

    return mysqli_affected_rows($conn);
}

function hapus_barang($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id");
    return mysqli_affected_rows($conn);
}

// ===================== PEMBELI =====================
function tampil_pembeli($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah_pembeli($data){
    global $conn;
    $nama   = htmlspecialchars($data["nama"]);
    $telp   = htmlspecialchars($data["no_hp"]);
    $alamat = htmlspecialchars($data["alamat"]);

    $query = "INSERT INTO pembeli (nama, no_hp, alamat) 
              VALUES ('$nama', '$telp', '$alamat')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function edit_pembeli($data){
    global $conn;
    $id     = $data["id_pembeli"];
    $nama   = htmlspecialchars($data["nama"]);
    $telp   = htmlspecialchars($data["no_hp"]);
    $alamat = htmlspecialchars($data["alamat"]);

    $query = "UPDATE pembeli SET 
                nama   = '$nama',
                no_hp  = '$telp',
                alamat = '$alamat'
              WHERE id_pembeli = $id";

    mysqli_query($conn, $query);

    if(mysqli_error($conn)){
        echo "Error SQL: " . mysqli_error($conn);
        exit;
    }

    return mysqli_affected_rows($conn);
}

function hapus_pembeli($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli = $id");
    return mysqli_affected_rows($conn);
}

// ===================== PEMBELIAN =====================
function tambah_pembelian($data) {
    global $conn;

    $id_pembeli = htmlspecialchars($data["id_pembeli"]);
    $id_barang  = htmlspecialchars($data["id_barang"]);
    $jml_beli   = htmlspecialchars($data["jml_beli"]);

    $barang = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id_barang = $id_barang");
    $row = mysqli_fetch_assoc($barang);
    $harga = $row['harga'];
    $stok  = $row['stok'];

    $total = $jml_beli * $harga;

    if ($jml_beli > $stok) {
        echo "<script>alert('Stok tidak cukup!');</script>";
        return 0;
    }

    $query = "INSERT INTO pembelian (id_pembeli, id_barang, jml_beli, total, tgl_pembelian) 
              VALUES ('$id_pembeli', '$id_barang', '$jml_beli', '$total', NOW())";

    if (!mysqli_query($conn, $query)) {
        die("Error insert pembelian: " . mysqli_error($conn));
    }

    mysqli_query($conn, "UPDATE barang SET stok = stok - $jml_beli WHERE id_barang = $id_barang");

    return mysqli_affected_rows($conn);
}

function tampil_pembelian($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function hapus_pembelian($id) {
    global $conn;

    $beli = mysqli_query($conn, "SELECT * FROM pembelian WHERE id_pembelian = $id");
    $b = mysqli_fetch_assoc($beli);

    mysqli_query($conn, "UPDATE barang SET stok = stok + {$b['jml_beli']} WHERE id_barang = {$b['id_barang']}");

    mysqli_query($conn, "DELETE FROM pembelian WHERE id_pembelian = $id");

    return mysqli_affected_rows($conn);
}

// ===================== LOGIN USER =====================
function login($username, $password) {
    global $conn;

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        return $user; // return data user kalau berhasil
    }
    return false; // gagal login
}

function register($username, $password, $role) {
    global $conn;
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $role);
    return mysqli_stmt_execute($stmt);
}


// Fungsi cek login
function cekLogin() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit;
    }
}