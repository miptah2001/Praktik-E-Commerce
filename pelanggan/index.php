<?php 
// ============================================
// DATA PELANGGAN (INDEX)
// Menampilkan daftar seluruh pelanggan dalam
// bentuk tabel. Pelanggan digunakan sebagai
// referensi saat transaksi penjualan.
// ============================================

// Sertakan koneksi database dan layout
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-users me-2"></i>Data Pelanggan</h5>
        <a href="tambah.php" class="btn btn-success btn-sm"><i class="fas fa-plus me-2"></i>Tambah Pelanggan</a>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
<thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // No urut tampilan tabel
                $no = 1;

                // Ambil semua data pelanggan terbaru (descending id)
                $query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");

                // Loop untuk menampilkan setiap baris data pelanggan
                while($data = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
                    <td><?= htmlspecialchars($data['alamat']); ?></td>
                    <td><?= htmlspecialchars($data['telepon']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>