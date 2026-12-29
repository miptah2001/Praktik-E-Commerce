<?php 
// ===============================
// Master Kategori Barang (INDEX)
// Menampilkan daftar kategori.
// ===============================

require_once __DIR__ . '/../config/koneksi.php';

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
<h5 class="mb-0 fw-bold text-success"><i class="fas fa-tags me-2"></i>Master Kategori Barang</h5>
        <a href="tambah.php" class="btn btn-success btn-sm"><i class="fas fa-plus me-2"></i>Tambah Kategori</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
<thead class="table-success">

                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kategori</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // No urut tampilan tabel
                    $no = 1;

                    // Ambil semua data kategori terbaru (descending id)
                    $query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");

                    // Jika tidak ada data, tampilkan pesan
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='3' class='text-center text-muted py-3'>Belum ada data kategori.</td></tr>";
                    }
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-warning text-white me-1"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?= $data['id_kategori']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>