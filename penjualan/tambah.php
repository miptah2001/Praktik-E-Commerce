<?php 
// ============================================
// FORM TRANSAKSI PENJUALAN BARU
// Memproses penambahan transaksi penjualan:
// cek stok, hitung subtotal, simpan master &
// detail penjualan, lalu kurangi stok otomatis.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Proses jika tombol "proses_transaksi" dikirim
if (isset($_POST['proses_transaksi'])) {
    // Tangkap input dari form transaksi
    $tanggal      = $_POST['tanggal'];      // Tanggal transaksi
    $id_pelanggan = $_POST['id_pelanggan']; // Pelanggan yang bertransaksi
    $id_barang    = $_POST['id_barang'];    // Barang yang dibeli
    $qty          = $_POST['qty'];          // Jumlah barang dibeli

    // ---- 1. Ambil harga jual & cek stok barang saat ini ----
    $query_barang = mysqli_query($koneksi, "SELECT harga_jual, stok, nama_barang FROM barang WHERE id_barang = '$id_barang'");
    $barang       = mysqli_fetch_array($query_barang);
    
    $harga_jual   = $barang['harga_jual'];   // Harga jual barang
    $stok_sekarang = $barang['stok'];        // Stok barang yang tersedia

    // ---- Validasi stok: jika qty melebihi stok, tolak transaksi ----
    if ($qty > $stok_sekarang) {
        echo "<script>alert('Gagal! Stok untuk ".$barang['nama_barang']." tidak mencukupi. Sisa stok: $stok_sekarang'); window.location='tambah.php';</script>";
        exit;
    }

    // ---- 2. Hitung subtotal (harga jual x qty) ----
    $subtotal = $harga_jual * $qty;
    $total_transaksi = $subtotal; // Karena 1 barang per transaksi, total = subtotal

    // ---- 3. Simpan data master ke tabel penjualan ----
    $insert_penjualan = mysqli_query($koneksi, "INSERT INTO penjualan (tanggal, id_pelanggan, total) VALUES ('$tanggal', '$id_pelanggan', '$total_transaksi')");
    
    if ($insert_penjualan) {
        // Ambil ID penjualan terakhir (auto increment) yang baru dibuat
        $id_penjualan_baru = mysqli_insert_id($koneksi);

        // ---- 4. Simpan detail ke tabel detail_penjualan ----
        mysqli_query($koneksi, "INSERT INTO detail_penjualan (id_penjualan, id_barang, qty, harga, subtotal) 
                                VALUES ('$id_penjualan_baru', '$id_barang', '$qty', '$harga_jual', '$subtotal')");

        // ---- 5. Kurangi stok barang secara otomatis ----
        mysqli_query($koneksi, "UPDATE barang SET stok = stok - $qty WHERE id_barang = '$id_barang'");

        // Tampilkan pesan sukses lalu kembali ke riwayat transaksi
        echo "<script>alert('Transaksi Berhasil Disimpan!'); window.location='index.php';</script>";
        exit;
    }
}

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-plus-circle me-2"></i>Form Transaksi Baru</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-h'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pelanggan</label>
                            <select name="id_pelanggan" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php 
                                $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                                while($p = mysqli_fetch_array($pelanggan)){
                                    echo "<option value='".$p['id_pelanggan']."'>".$p['nama_pelanggan']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Pilih Barang</label>
                            <select name="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang (Harga Jual & Sisa Stok) --</option>
                                <?php 
                                $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                                while($b = mysqli_fetch_array($barang)){
                                    echo "<option value='".$b['id_barang']."'>".$b['nama_barang']." - Rp ".number_format($b['harga_jual'], 0, ',', '.')." [Stok: ".$b['stok']."]</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jumlah (Qty)</label>
                            <input type="number" name="qty" class="form-control" min="1" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" name="proses_transaksi" class="btn btn-success"><i class="fas fa-check-circle me-2"></i>Selesai & Simpan</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>