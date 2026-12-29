<?php 
// ===============================
// Tambah Supplier (FORM)
// Menyimpan data supplier ke tabel supplier.
// ===============================

require_once __DIR__ . '/../config/koneksi.php';

// Proses submit form
if (isset($_POST['simpan'])) {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    
    
    // Simpan supplier baru
    $query = mysqli_query($koneksi, "INSERT INTO supplier (nama_supplier, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')");

    // Jika berhasil, kembali ke halaman index
    if ($query) {
        header("Location: index.php");
        exit;
    }
}

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Tambah Supplier</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" class="form-control" required>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-success"><i class="fas fa-save me-2"></i>Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>