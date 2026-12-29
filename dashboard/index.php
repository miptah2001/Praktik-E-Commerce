<?php 
// ============================================
// HALAMAN DASHBOARD
// Menampilkan ringkasan statistik, notifikasi
// stok minimum, dan grafik penjualan.
// ============================================

// Sertakan koneksi database dan layout header/sidebar
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';

// ---- 1. Hitung ringkasan statistik dashboard (query aggregate) ----
$total_barang    = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang"))['total'];    // Jumlah barang
$total_supplier  = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM supplier"))['total'];  // Jumlah supplier
$total_pelanggan = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan"))['total']; // Jumlah pelanggan
$total_transaksi = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan"))['total']; // Jumlah transaksi
$total_omset     = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(total) AS total FROM penjualan"))['total']; // Total omset (SUM total penjualan)
$total_kategori  = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori"))['total'];  // Jumlah kategori
?>
<?php
session_start();
// Proteksi halaman: Jika belum login, tendang balik ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/koneksi.php';
?>

<link rel="stylesheet" href="/retail/assets/css/dashboard-anim.css">

<div class="row g-3 mb-4 dashboard-anim">
    <!-- statistik bergerak -->
    <?php
    // Notifikasi stok minimum (stok rendah)
    $batas_stok_minimum = 5;
    $sql_stok_min = mysqli_query(
        $koneksi,
        "SELECT b.id_barang, b.nama_barang, b.stok, k.nama_kategori, s.nama_supplier
         FROM barang b
         INNER JOIN kategori k ON k.id_kategori = b.id_kategori
         INNER JOIN supplier s ON s.id_supplier = b.id_supplier
         WHERE b.stok <= '$batas_stok_minimum'
         ORDER BY b.stok ASC, b.nama_barang ASC"
    );
    $stok_min_rows = mysqli_num_rows($sql_stok_min);
    ?>

    <div class="col-md-12 mb-2">
        <div class="alert alert-warning border-0 shadow-sm d-flex justify-content-between align-items-start" role="alert">
            <div>
                <div class="fw-bold text-dark mb-1"><i class="fas fa-bell me-2 text-warning"></i>Notifikasi Stok Minimum</div>
                <div class="text-muted small">
                    Barang dengan stok ≤ <?= (int)$batas_stok_minimum; ?>: <span class="fw-bold text-dark"><?= (int)$stok_min_rows; ?></span> item
                </div>
            </div>
            <a href="/retail/barang/index.php" class="btn btn-sm btn-outline-warning">
                Lihat Data Barang
            </a>
        </div>

        <?php if ($stok_min_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr class="table-light">
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_array($sql_stok_min)): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']); ?></span></td>
                                <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
                                <td class="text-end">
                                    <span class="badge bg-danger"><?= (int)$row['stok']; ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-muted small">Tidak ada barang dengan stok rendah.</div>
        <?php endif; ?>
    </div>

    <div class="col-md-2.5 col-lg-3">

        <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center rounded border-0">
            <div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= $total_barang; ?></h3>
                <p class="fs-6 text-muted mb-0">Varian Barang</p>
            </div>
            <i class="fas fa-box fs-2 text-primary bg-light p-3 rounded"></i>
        </div>
    </div>
    <div class="col-md-2.5 col-lg-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center rounded border-0">
            <div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= $total_supplier; ?></h3>
                <p class="fs-6 text-muted mb-0">Mitra Supplier</p>
            </div>
            <i class="fas fa-truck fs-2 text-success bg-light p-3 rounded"></i>
        </div>
    </div>
    <div class="col-md-2.5 col-lg-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center rounded border-0">
            <div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= $total_pelanggan; ?></h3>
                <p class="fs-6 text-muted mb-0">Data Pelanggan</p>
            </div>
            <i class="fas fa-users fs-2 text-warning bg-light p-3 rounded"></i>
        </div>
    </div>
    <div class="col-md-2.5 col-lg-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center rounded border-0">
            <div>
                <h3 class="fs-3 fw-bold text-dark mb-0">Rp <?= number_format($total_omset ?? 0, 0, ',', '.'); ?></h3>
                <p class="fs-6 text-muted mb-0">Total Pendapatan</p>
            </div>
            <i class="fas fa-wallet fs-2 text-danger bg-light p-3 rounded"></i>
        </div>
    </div>

    <div class="col-md-2.5 col-lg-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center rounded border-0">
            <div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= $total_kategori; ?></h3>
                <p class="fs-6 text-muted mb-0">Jumlah Kategori</p>
            </div>
            <i class="fas fa-tags fs-2 text-primary bg-light p-3 rounded"></i>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
<div class="card shadow-sm border-0 h-100 dashboard-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i>Grafik Tren Pendapatan Bulanan</h6>
            </div>
            <div class="card-body">
                <canvas id="grafikPenjualan" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
<div class="card shadow-sm border-0 h-100 dashboard-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-success"></i>Proporsi Kategori Produk</h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="grafikKategori" width="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// --- GRAFIK 1: TREN PENJUALAN BULANAN (BAR CHART) ---
<?php 
$label_bulan = [];
$data_total  = [];
$sql_grafik_bar = mysqli_query($koneksi, "SELECT MONTHNAME(tanggal) AS nama_bulan, SUM(total) AS total_omset FROM penjualan GROUP BY MONTH(tanggal) ORDER BY MONTH(tanggal) ASC");
while($bar = mysqli_fetch_array($sql_grafik_bar)){
    $label_bulan[] = $bar['nama_bulan'];
    $data_total[]  = $bar['total_omset'];
}
?>

// Menggunakan '2d' (bukan '22d')
const ctxBar = document.getElementById('grafikPenjualan').getContext('2d');
new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_bulan); ?>,
        datasets: [{
            label: 'Nominal Pendapatan (Rp)',
            data: <?= json_encode($data_total); ?>,
            backgroundColor: '#0d6efd',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});


// --- GRAFIK 2: BARANG TERLARIS (PIE CHART) ---
<?php 
$label_laris = [];
$qty_terjual = [];
$sql_top_item = mysqli_query($koneksi, "SELECT b.nama_barang, SUM(dp.qty) AS total_terjual FROM detail_penjualan dp INNER JOIN barang b ON b.id_barang = dp.id_barang GROUP BY b.id_barang ORDER BY total_terjual DESC LIMIT 5");
while($top = mysqli_fetch_array($sql_top_item)){
    $label_laris[] = $top['nama_barang'];
    $qty_terjual[] = $top['total_terjual'];
}
?>

// Pastikan ctxPie di bawah ini hanya dideklarasikan SATU kali saja di seluruh halaman
const ctxPie = document.getElementById('grafikKategori').getContext('2d');
new Chart(ctxPie, {
    type: 'pie', 
    data: {
        labels: <?= json_encode($label_laris); ?>, 
        datasets: [{
            data: <?= json_encode($qty_terjual); ?>, 
            backgroundColor: ['#ffc107', '#198754', '#0d6efd', '#dc3545', '#6c757d']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>