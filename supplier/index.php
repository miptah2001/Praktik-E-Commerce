<?php 
// ===============================
// Master Supplier (INDEX)
// Menampilkan daftar supplier.
// ===============================

require_once __DIR__ . '/../config/koneksi.php';

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-success"><i class="fas fa-truck me-2"></i>Master Supplier</h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="ekspor_excel.php" class="btn btn-success btn-sm"><i class="fas fa-file-excel me-2"></i>Export Excel</a>
            <a href="tambah.php" class="btn btn-success btn-sm"><i class="fas fa-plus me-2"></i>Tambah Supplier</a>
        </div>
    </div>
    <div class="card-body">
        <?php $q = isset($_GET['q']) ? trim($_GET['q']) : ''; ?>
        <form method="GET" class="mb-3" autocomplete="off">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari nama, alamat, atau telepon..." value="<?= htmlspecialchars($q); ?>">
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
                        <th width="5%">No</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // No urut tampilan tabel
                    $no = 1;

                    // Ambil semua data supplier terbaru (descending id)
                    if ($q !== '') {
                        $q_esc = mysqli_real_escape_string($koneksi, $q);
                        $query = mysqli_query($koneksi, "SELECT * FROM supplier
                            WHERE nama_supplier LIKE '%$q_esc%'
                               OR alamat LIKE '%$q_esc%'
                               OR telepon LIKE '%$q_esc%'
                            ORDER BY id_supplier DESC");
                    } else {
                        $query = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY id_supplier DESC");
                    }

                    // Jika tidak ada data, tampilkan pesan
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' class='text-center text-muted py-3'>Belum ada data supplier.</td></tr>";
                    }
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['nama_supplier']); ?></td>
                        <td><?= htmlspecialchars($data['alamat']); ?></td>
                        <td><?= htmlspecialchars($data['telepon']); ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $data['id_supplier']; ?>" class="btn btn-sm btn-warning text-white me-1"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?= $data['id_supplier']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data supplier ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>