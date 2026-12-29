<?php
// ============================================
// EKSPOR LAPORAN PENJUALAN KE EXCEL
// File ini menghasilkan file .xls berisi laporan
// penjualan berdasarkan periode tanggal yang
// dikirim melalui URL.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Tangkap parameter tanggal dari URL (dikirim dari halaman laporan)
$tgl_awal  = $_GET['tgl_awal'];  // Tanggal awal periode
$tgl_akhir = $_GET['tgl_akhir']; // Tanggal akhir periode

// Set header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan_".$tgl_awal."_to_".$tgl_akhir.".xls");
?>
<h2>Laporan Penjualan Toko Retail</h2>

<p>Periode: <?= $tgl_awal; ?> s/d <?= $tgl_akhir; ?></p>
<table border="1">
    <thead>
        <tr style="background-color: #cccccc;">
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Nama Pelanggan</th>
            <th>Total Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1; $total = 0;
        $query = mysqli_query($koneksi, "SELECT p.*, pl.nama_pelanggan FROM penjualan p INNER JOIN pelanggan pl ON pl.id_pelanggan=p.id_pelanggan WHERE p.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'");
        while($row = mysqli_fetch_array($query)){
            $total += $row['total'];
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td>TRX-<?= str_pad($row['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['nama_pelanggan']; ?></td>
            <td><?= $row['total']; ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="4" align="right"><b>TOTAL</b></td>
            <td><b><?= $total; ?></b></td>
        </tr>
    </tbody>
</table>