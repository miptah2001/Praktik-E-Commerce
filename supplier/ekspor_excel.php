<?php
// ============================================
// EKSPOR DATA SUPPLIER KE EXCEL
// File ini menghasilkan file .xls berisi data
// supplier yang langsung terunduh oleh browser.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Set header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Supplier.xls");

// Ambil semua data supplier terbaru (descending id)
$sql = "SELECT * FROM supplier ORDER BY id_supplier DESC";
$query = mysqli_query($koneksi, $sql);
?>
<h2>Data Supplier</h2>
<table border="1">
    <thead>
        <tr style="background-color: #cccccc;">
            <th>No</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while($row = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_supplier']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td><?= $row['telepon']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

