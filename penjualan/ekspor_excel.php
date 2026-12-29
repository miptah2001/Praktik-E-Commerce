<?php
// ============================================
// EKSPOR DATA PENJUALAN KE EXCEL
// File ini menghasilkan file .xls berisi data
// transaksi penjualan berdasarkan filter periode
// tanggal (default: bulan berjalan).
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Tangkap parameter tanggal dari URL, default bulan berjalan
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01'); // Awal bulan ini
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d'); // Hari ini

// Set header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Penjualan_{$tgl_awal}_to_{$tgl_akhir}.xls");

// Ambil data penjualan + nama pelanggan dalam periode tanggal tertentu
$sql = "SELECT p.id_penjualan, p.tanggal, pl.nama_pelanggan, p.total
        FROM penjualan p
        INNER JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
        WHERE p.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY p.tanggal ASC";

$query = mysqli_query($koneksi, $sql);

?>
<h2>Data Penjualan</h2>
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
        $no = 1;
        $total = 0;
        while($row = mysqli_fetch_array($query)){
            $total += (float)$row['total'];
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

