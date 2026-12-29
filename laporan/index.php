<?php 
// ============================================
// HALAMAN LAPORAN PENJUALAN
// Menampilkan laporan penjualan berdasarkan
// periode tanggal, peringkat barang terlaris,
// dan peringatan stok menipis.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database
require_once __DIR__ . '/../layouts/header.php'; // Layout header
require_once __DIR__ . '/../layouts/sidebar.php'; // Layout sidebar

// Set default periode: awal bulan ini sampai hari ini
// Jika user mengirim tgl_awal/tgl_akhir via GET, gunakan nilai tersebut
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="mb-3">
    <a href="ekspor_excel.php?tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>" class="btn btn-success btn-sm me-2" target="_blank"><i class="fas fa-file-excel me-2"></i>Ekspor Excel</a>
    <a href="ekspor_pdf.php?tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>" class="btn btn-danger btn-sm" target="_blank"><i class="fas fa-file-pdf me-2"></i>Cetak PDF / Print</a>
</div>

<div class="card shadow-sm border-0 mb-4">
<div class="card-header bg-success text-white py-3">
        <h5 class="mb-0 fs-6 fw-bold"><i class="fas fa-list me-2"></i>Laporan Penjualan Periode (<?= date('d/m/Y', strtotime($tgl_awal)); ?> - <?= date('d/m/Y', strtotime($tgl_akhir)); ?>)</h5>
    </div>
    <div class="card-body">
<table class="table table-striped table-success align-middle laporan-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th class="text-end">Total Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total_pendapatan = 0;
                $sql_pjl = "SELECT p.id_penjualan, p.tanggal, pl.nama_pelanggan, p.total 
                            FROM penjualan p 
                            INNER JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan 
                            WHERE p.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' 
                            ORDER BY p.tanggal ASC";
                $query_pjl = mysqli_query($koneksi, $sql_pjl);
                
                while($row = mysqli_fetch_array($query_pjl)){
                    $total_pendapatan += $row['total'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>TRX-<?= str_pad($row['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td class="text-end fw-semibold">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
                <tr class="table-light fw-bold">
                    <td colspan="4" class="text-end">TOTAL PENDAPATAN :</td>
                    <td class="text-end text-success">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0 fs-6 fw-bold"><i class="fas fa-fire me-2"></i>Peringkat Barang Terlaris</h5>
            </div>
            <div class="card-body">
<table class="table table-hover laporan-table">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th class="text-center">Total Terjual (Qty)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql_laris = "SELECT b.nama_barang, SUM(dp.qty) AS total_terjual 
                                      FROM detail_penjualan dp 
                                      INNER JOIN barang b ON b.id_barang = dp.id_barang 
                                      GROUP BY b.id_barang 
                                      ORDER BY total_terjual DESC LIMIT 5";
                        $query_laris = mysqli_query($koneksi, $sql_laris);
                        while($lrs = mysqli_fetch_array($query_laris)){
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($lrs['nama_barang']); ?></td>
                            <td class="text-center fw-bold text-primary"><?= $lrs['total_terjual']; ?> Pcs</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white py-3">
                <h5 class="mb-0 fs-6 fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Peringatan Stok Menipis (<= 5)</h5>
            </div>
            <div class="card-body">
<table class="table table-hover laporan-table">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th class="text-center">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql_stok = "SELECT nama_barang, stok FROM barang WHERE stok <= 5 ORDER BY stok ASC";
                        $query_stok = mysqli_query($koneksi, $sql_stok);
                        if(mysqli_num_rows($query_stok) == 0){
                            echo "<tr><td colspan='2' class='text-center text-muted'>Semua stok barang aman.</td></tr>";
                        }
                        while($stk = mysqli_fetch_array($query_stok)){
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($stk['nama_barang']); ?></td>
                            <td class="text-center"><span class="badge bg-danger"><?= $stk['stok']; ?> tersisa</span></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/retail/assets/css/laporan-anim.css">

<?php include __DIR__ . '/../layouts/footer.php'; ?>
