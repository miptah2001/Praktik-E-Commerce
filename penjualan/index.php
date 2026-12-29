<?php 
// ============================================
// RIWAYAT TRANSAKSI PENJUALAN (INDEX)
// Menampilkan daftar transaksi penjualan dengan
// fitur filter tanggal dan pencarian.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database
require_once __DIR__ . '/../layouts/header.php'; // Layout header
require_once __DIR__ . '/../layouts/sidebar.php'; // Layout sidebar

// Default tanggal filter: awal bulan ini sampai hari ini
// Jika user mengirim tgl_awal/tgl_akhir via GET, gunakan nilai tersebut
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');
?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-shopping-cart me-2"></i>Riwayat Transaksi Penjualan</h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="ekspor_excel.php?tgl_awal=<?= $tgl_awal; ?>&tgl_akhir=<?= $tgl_akhir; ?>" class="btn btn-success btn-sm" target="_blank">
                <i class="fas fa-file-excel me-2"></i>Export Excel
            </a>
            <a href="tambah.php" class="btn btn-success btn-sm"><i class="fas fa-plus me-2"></i>Entri Transaksi Baru</a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end" autocomplete="off">
            <div class="col-md-4">
                <label class="form-label fw-bold">Tanggal Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php $q = isset($_GET['q']) ? trim($_GET['q']) : ''; ?>
        <form method="GET" class="mb-3" autocomplete="off">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari ID/TRX, tanggal, atau nama pelanggan..." value="<?= htmlspecialchars($q); ?>">
                <button class="btn btn-success" type="submit"><i class="fas fa-search me-1"></i> Cari</button>
                <?php if($q !== ''): ?>
                    <a class="btn btn-outline-secondary" href="index.php"><i class="fas fa-times me-1"></i>Reset</a>
                <?php endif; ?>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
<thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>ID Penjualan</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Belanja</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    // Melakukan JOIN ke tabel pelanggan untuk mendapatkan nama
                    if ($q !== '') {
                        $q_esc = mysqli_real_escape_string($koneksi, $q);
                        $sql = "SELECT penjualan.*, pelanggan.nama_pelanggan 
                                FROM penjualan 
                                INNER JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan 
                                WHERE CAST(penjualan.id_penjualan AS CHAR) LIKE '%$q_esc%'
                                   OR penjualan.tanggal LIKE '%$q_esc%'
                                   OR pelanggan.nama_pelanggan LIKE '%$q_esc%'
                                ORDER BY penjualan.id_penjualan DESC";
                    } else {
                        $sql = "SELECT penjualan.*, pelanggan.nama_pelanggan 
                                FROM penjualan 
                                INNER JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan 
                                ORDER BY penjualan.id_penjualan DESC";
                    }
                    $query = mysqli_query($koneksi, $sql);
                    
                    if(mysqli_num_rows($query) == 0){
                        echo "<tr><td colspan='6' class='text-center text-muted py-3'>Belum ada riwayat transaksi.</td></tr>";
                    }
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>TRX-<?= str_pad($data['id_penjualan'], 4, "0", STR_PAD_LEFT); ?></td>
                        <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>
                        <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
                        <td class="fw-bold text-success">Rp <?= number_format($data['total'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="detail.php?id=<?= $data['id_penjualan']; ?>" class="btn btn-info btn-sm text-white"><i class="fas fa-eye me-1"></i> Detail</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>