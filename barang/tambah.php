<?php 
// ===============================
// Tambah Barang (FORM)
// Menyimpan data barang ke tabel barang.
// ===============================

require_once __DIR__ . '/../config/koneksi.php';

// Proses submit form
if (isset($_POST['simpan'])) {
    $id_kategori = $_POST['id_kategori'];
    $id_supplier = $_POST['id_supplier'];
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];

    // Simpan data barang
    $insert = mysqli_query($koneksi, "INSERT INTO barang (id_kategori, id_supplier, nama_barang, harga_beli, harga_jual, stok) 
              VALUES ('$id_kategori', '$id_supplier', '$nama_barang', '$harga_beli', '$harga_jual', '$stok')");

    // Jika berhasil, kembali ke halaman index
    if ($insert) {
        header("Location: index.php");
        exit;
    }
}

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-dark">Tambah Barang Baru</h5>
    </div>
    <div class="card-body">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php 
                        $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_array($kat)){
                            echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Supplier</label>
                    <select name="id_supplier" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php 
                        $sup = mysqli_query($koneksi, "SELECT * FROM supplier");
                        while($s = mysqli_fetch_array($sup)){
                            echo "<option value='".$s['id_supplier']."'>".$s['nama_supplier']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
            </div>
            <button type="submit" name="simpan" class="btn btn-success mt-2"><i class="fas fa-save me-2"></i>Simpan Barang</button>
            <a href="index.php" class="btn btn-secondary mt-2">Kembali</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>