<?php
// ============================================
// EKSPOR DATA BARANG KE EXCEL
// File ini menghasilkan file .xls berisi data
// barang yang langsung terunduh oleh browser.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Set header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Barang.xls");

// Ambil data barang + nama kategori + nama supplier (relasi JOIN)
$sql = "SELECT b.*, k.nama_kategori, s.nama_supplier
        FROM barang b
        INNER JOIN kategori k ON b.id_kategori = k.id_kategori
        INNER JOIN supplier s ON b.id_supplier = s.id_supplier
        ORDER BY b.id_barang DESC";

$query = mysqli_query($koneksi, $sql);
?>
<h2>Data Barang</h2>
<table border="1">
    <thead>
        <tr style="background-color: #cccccc;">
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Supplier</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while($row = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['nama_supplier']; ?></td>
            <td><?= $row['harga_beli']; ?></td>
            <td><?= $row['harga_jual']; ?></td>
            <td><?= $row['stok']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

