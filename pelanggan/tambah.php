<?php 
// ============================================
// TAMBAH PELANGGAN (FORM)
// Menyimpan data pelanggan baru ke tabel
// pelanggan. Pelanggan digunakan saat transaksi.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Proses jika tombol "simpan" dikirim (form disubmit)
if (isset($_POST['simpan'])) {
    // Tangkap input dan bersihkan dari karakter spesial
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);

    // Simpan pelanggan baru ke database
    mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')");

    // Jika berhasil, kembali ke halaman index
    header("Location: index.php");
    exit;
}
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>
<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-header bg-white py-3"><h5>Tambah Pelanggan</h5></div>
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-3"><label class="form-label">Nama Pelanggan</label><input type="text" name="nama_pelanggan" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" required></textarea></div>
            <div class="mb-3"><label class="form-label">Telepon</label><input type="text" name="telepon" class="form-control" required></div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>