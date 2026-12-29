<?php 
// ============================================
// EDIT SUPPLIER
// Menampilkan form untuk mengubah data supplier
// yang sudah ada berdasarkan ID yang dikirim.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID supplier dari URL (?id=...)
$id = $_GET['id'];

// Ambil data supplier lama berdasarkan ID agar bisa diisi ke form
$query_data = mysqli_query($koneksi, "SELECT * FROM supplier WHERE id_supplier='$id'");
$data = mysqli_fetch_array($query_data);

// Proses jika tombol "update" dikirim (form disubmit)
if (isset($_POST['update'])) {
    // Bersihkan input dari karakter spesial agar aman
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    
    // Lakukan UPDATE data supplier di database
    $update = mysqli_query($koneksi, "UPDATE supplier SET nama_supplier='$nama', alamat='$alamat', telepon='$telepon' WHERE id_supplier='$id'");

    // Jika berhasil diupdate, kembali ke halaman index
    if ($update) {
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
                <h5 class="mb-0 fw-bold text-dark">Ubah Data Supplier</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" value="<?= htmlspecialchars($data['nama_supplier']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($data['telepon']); ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-warning text-white"><i class="fas fa-edit me-2"></i>Ubah</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>