<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Warung Madura</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2">

                <!-- HOME -->
                <li class="nav-item">
                  <?php if (in_array($_SESSION['role'], ['superadmin','admin','kasir'])): ?>
                      <a class="btn btn-outline-secondary btn-sm" href="index.php">Home</a>
                  <?php else: ?>
                      <a class="btn btn-outline-secondary btn-sm disabled opacity-50" href="#">Home</a>
                  <?php endif; ?>
                </li>

                <!-- BARANG -->
                <li class="nav-item">
                  <?php if (in_array($_SESSION['role'], ['superadmin','admin','inventory'])): ?>
                      <a class="btn btn-outline-secondary btn-sm" href="data_barang.php">Barang</a>
                  <?php else: ?>
                      <a class="btn btn-outline-secondary btn-sm disabled opacity-50" href="#">Barang</a>
                  <?php endif; ?>
                </li>

                <!-- PEMBELI -->
                <li class="nav-item">
                  <?php if (in_array($_SESSION['role'], ['superadmin','admin','inventory'])): ?>
                      <a class="btn btn-outline-secondary btn-sm" href="data_pembeli.php">Pembeli</a>
                  <?php else: ?>
                      <a class="btn btn-outline-secondary btn-sm disabled opacity-50" href="#">Pembeli</a>
                  <?php endif; ?>
                </li>

                <!-- PEMBELIAN -->
                <li class="nav-item">
                  <?php if (in_array($_SESSION['role'], ['superadmin','admin','kasir'])): ?>
                      <a class="btn btn-outline-secondary btn-sm" href="data_pembelian.php">Pembelian</a>
                  <?php else: ?>
                      <a class="btn btn-outline-secondary btn-sm disabled opacity-50" href="#">Pembelian</a>
                  <?php endif; ?>
                </li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
