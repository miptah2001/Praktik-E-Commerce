<?php 
// ============================================
// EDIT BARANG
// Menampilkan form untuk mengubah data barang
// yang sudah ada berdasarkan ID yang dikirim.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID barang dari URL (?id=...)
$id = $_GET['id'];

// Ambil data barang lama berdasarkan ID agar bisa diisi ke form
$query_barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_array($query_barang);

// Proses jika tombol "update" dikirim (form disubmit)
if (isset($_POST['update'])) {
    // Tangkap & bersihkan input dari form
    $id_kategori = $_POST['id_kategori']; // ID kategori terpilih
    $id_supplier = $_POST['id_supplier']; // ID supplier terpilih
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']); // Bersihkan nama barang
    $harga_beli  = $_POST['harga_beli']; // Harga beli baru
    $harga_jual  = $_POST['harga_jual']; // Harga jual baru
    $stok        = $_POST['stok'];       // Stok baru

    // Lakukan UPDATE data barang di database
    $update = mysqli_query($koneksi, "UPDATE barang SET 
                id_kategori='$id_kategori', 
                id_supplier='$id_supplier', 
                nama_barang='$nama_barang', 
                harga_beli='$harga_beli', 
                harga_jual='$harga_jual', 
                stok='$stok' 
              WHERE id_barang='$id'");

    // Jika berhasil diupdate, kembali ke halaman index
    if ($update) {
        header("Location: index.php");
        exit;
    }
}


require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-dark">Ubah Data Barang</h5>
    </div>
    <div class="card-body">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php 
                        $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_array($kat)){
                            $selected = ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
                            echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Supplier</label>
                    <select name="id_supplier" class="form-select" required>
                        <?php 
                        $sup = mysqli_query($koneksi, "SELECT * FROM supplier");
                        while($s = mysqli_fetch_array($sup)){
                            $selected = ($s['id_supplier'] == $data['id_supplier']) ? 'selected' : '';
                            echo "<option value='".$s['id_supplier']."' $selected>".$s['nama_supplier']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" value="<?= $data['harga_beli']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" value="<?= $data['harga_jual']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                </div>
            </div>
            <button type="submit" name="update" class="btn btn-warning text-white mt-2"><i class="fas fa-edit me-2"></i>Ubah Barang</button>
            <a href="index.php" class="btn btn-secondary mt-2">Batal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>