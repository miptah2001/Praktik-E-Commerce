<?php
// ============================================
// CETAK LAPORAN PENJUALAN (PDF / PRINT)
// File ini menampilkan laporan penjualan dalam
// format siap cetak. Saat halaman dibuka, browser
// otomatis memanggil fungsi print (window.print).
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Tangkap parameter tanggal dari URL (dikirim dari halaman laporan)
$tgl_awal  = $_GET['tgl_awal'];  // Tanggal awal periode
$tgl_akhir = $_GET['tgl_akhir']; // Tanggal akhir periode
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" onload="window.print()">
    <div class="text-center mb-4">
        <h2>LAPORAN PENJUALAN TOKO RETAIL</h2>
        <p>Periode Tanggal: <?= date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)); ?></p>
        <hr>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; $total = 0;
            $query = mysqli_query($koneksi, "SELECT p.*, pl.nama_pelanggan FROM penjualan p INNER JOIN pelanggan pl ON pl.id_pelanggan=p.id_pelanggan WHERE p.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'");
            while($row = mysqli_fetch_array($query)){ $total += $row['total']; ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>TRX-<?= str_pad($row['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                <td><?= $row['nama_pelanggan']; ?></td>
                <td class="text-end">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
            <tr class="fw-bold">
                <td colspan="4" class="text-end">TOTAL:</td>
                <td class="text-end">Rp <?= number_format($total, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>