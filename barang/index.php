<?php 
// ===============================
// Master Data Barang (INDEX)
// Menampilkan daftar barang lengkap dengan kategori dan supplier.
// ===============================

// Koneksi database
require_once __DIR__ . '/../config/koneksi.php';

// Layout header & sidebar
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
<h5 class="mb-0 fw-bold text-success"><i class="fas fa-box me-2"></i>Master Data Barang</h5>
        <a href="tambah.php" class="btn btn-success btn-sm"><i class="fas fa-plus me-2"></i>Tambah Barang</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
<thead class="table-success">

                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // No urut tampilan tabel
                    $no = 1;

                    // Query untuk mengambil data barang + relasi:
                    // - nama kategori dari tabel kategori
                    // - nama supplier dari tabel supplier
                    $sql = "SELECT barang.*, kategori.nama_kategori, supplier.nama_supplier 
                            FROM barang 
                            INNER JOIN kategori ON barang.id_kategori = kategori.id_kategori
                            INNER JOIN supplier ON barang.id_supplier = supplier.id_supplier
                            ORDER BY barang.id_barang DESC";

                    // Eksekusi query
                    $query = mysqli_query($koneksi, $sql);

                    // Jika tidak ada data, tampilkan pesan
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='8' class='text-center text-muted py-3'>Belum ada data barang.</td></tr>";
                    }
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>fw-bold <?= htmlspecialchars($data['nama_barang']); ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($data['nama_kategori']); ?></span></td>
                        <td><?= htmlspecialchars($data['nama_supplier']); ?></td>
                        <td>Rp <?= number_format($data['harga_beli'], 0, ',', '.'); ?></td>
                        <td>Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge <?= ($data['stok'] <= 5) ? 'bg-danger' : 'bg-success'; ?>">
                                <?= $data['stok']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $data['id_barang']; ?>" class="btn btn-sm btn-warning text-white me-1"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?= $data['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus barang ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>