<?php 
// ============================================
// EDIT KATEGORI
// Menampilkan form untuk mengubah data kategori
// yang sudah ada berdasarkan ID yang dikirim.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID kategori dari URL (?id=...) untuk proses edit
$id = $_GET['id'];

// Ambil data kategori lama berdasarkan ID agar bisa diisi ke form
$query_data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$data = mysqli_fetch_array($query_data);

// Proses jika tombol "update" dikirim (form disubmit)
if (isset($_POST['update'])) {
    // Bersihkan input nama kategori dari karakter spesial
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

    // Lakukan UPDATE data kategori di database
    $update = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama_kategori' WHERE id_kategori='$id'");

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
                <h5 class="mb-0 fw-bold text-dark">Ubah Data Kategori</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($data['nama_kategori']); ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-warning text-white"><i class="fas fa-edit me-2"></i>Ubah</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>