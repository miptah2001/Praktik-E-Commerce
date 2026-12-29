<?php 
// ============================================
// DETAIL / NOTA TRANSAKSI PENJUALAN
// Menampilkan rincian satu transaksi penjualan
// (informasi pelanggan, item barang, dan total)
// berdasarkan ID yang dikirim.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID penjualan dari URL (?id=...)
$id_penjualan = $_GET['id'];

// Ambil data induk transaksi + data pelanggan (relasi JOIN)
$sql_invoice = "SELECT penjualan.*, pelanggan.nama_pelanggan, pelanggan.telepon, pelanggan.alamat 
                FROM penjualan 
                INNER JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan 
                WHERE penjualan.id_penjualan = '$id_penjualan'";
$query_invoice = mysqli_query($koneksi, $sql_invoice);
$invoice = mysqli_fetch_array($query_invoice); // Simpan data nota/invoice

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-file-invoice me-2"></i>Rincian Nota #TRX-<?= str_pad($invoice['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></h5>
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali ke Riwayat</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr><td width="35%">ID Transaksi</td><td>: <strong>TRX-<?= str_pad($invoice['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></strong></td></tr>
                    <tr><td>Tanggal Pelaksanaan</td><td>: <?= date('d F Y', strtotime($invoice['tanggal'])); ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr><td width="35%">Nama Pelanggan</td><td>: <?= htmlspecialchars($invoice['nama_pelanggan']); ?></td></tr>
                    <tr><td>No. Telepon</td><td>: <?= htmlspecialchars($invoice['telepon']); ?></td></tr>
                </table>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Item Nama Barang</th>
                    <th width="15%" class="text-end">Harga Satuan</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="20%" class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $query_item = mysqli_query($koneksi, "SELECT detail_penjualan.*, barang.nama_barang 
                                                    FROM detail_penjualan 
                                                    INNER JOIN barang ON detail_penjualan.id_barang = barang.id_barang 
                                                    WHERE detail_penjualan.id_penjualan = '$id_penjualan'");
                while($item = mysqli_fetch_array($query_item)){
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama_barang']); ?></td>
                    <td class="text-end">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?= $item['qty']; ?></td>
                    <td class="text-end fw-semibold">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class="table-group-divider">
                    <td colspan="3" class="text-end fw-bold fs-5">Total Pembayaran:</td>
                    <td class="text-end fw-bold text-success fs-5">Rp <?= number_format($invoice['total'], 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>