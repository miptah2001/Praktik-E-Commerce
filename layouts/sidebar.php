<?php
// ============================================
// LAYOUT SIDEBAR & NAVBAR
// File ini menampilkan menu navigasi samping
// (sidebar) dan bar navegasi atas (navbar).
// ============================================

// Mengambil URL halaman yang sedang dibuka untuk
// menandai menu mana yang aktif (highlight)
$current_page = $_SERVER['REQUEST_URI'];
?>
<div class="bg-primary text-white" id="sidebar-wrapper">
    <div class="sidebar-heading text-center fw-bold text-uppercase border-bottom border-secondary">
        <i class="fas fa-store me-2 text-primary"></i>Toko Retail 
    </div>



    <div class="list-group list-group-flush my-3">

        <a href="/retail/dashboard/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'dashboard') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
        <a href="/retail/kategori/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'kategori') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-tags me-2"></i>Data Kategori
        </a>
        <a href="/retail/supplier/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'supplier') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-truck me-2"></i>Data Supplier
        </a>
        <a href="/retail/barang/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'barang') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-box me-2"></i>Data Barang
        </a>
        <a href="/retail/pelanggan/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'pelanggan') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-users me-2"></i>Data Pelanggan
        </a>
        <a href="/retail/penjualan/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'penjualan') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-shopping-cart me-2"></i>Transaksi Penjualan
        </a>
        <a href="/retail/laporan/index.php" class="list-group-item list-group-item-action bg-transparent text-white <?= (strpos($current_page, 'laporan') !== false) ? 'active-menu' : ''; ?>">
            <i class="fas fa-file-invoice-dollar me-2"></i>Laporan Penjualan
        </a>

        <a href="../logout.php" class="list-group-item list-group-item-action bg-transparent text-white fw-bold mt-4" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
            <i class="fas fa-sign-out-alt me-2"></i> Logout / Keluar
        </a>


    </div>
</div>
<div id="page-content-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 border-bottom shadow-sm">
        <div class="container-fluid p-0">
            <span class="navbar-brand mb-0 h1 fs-5 text-secondary">Sistem Informasi Penjualan Retail</span>

            <div class="ms-auto text-muted small d-flex align-items-center gap-3">
                <div class="fw-semibold text-secondary">Selamat Datang,<span class="ms-1 text-dark"><strong><?= isset($_SESSION['nama']) ? $_SESSION['nama'] : '-'; ?></strong></span></div>
                <div>
                    <i class="far fa-calendar-alt me-1"></i> <?= date('d M Y'); ?>
                </div>
            </div>


        </div>
    </nav>
    <div class="container-fluid px-4 py-4">

