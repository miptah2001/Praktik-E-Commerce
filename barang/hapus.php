<?php 
// ============================================
// HAPUS BARANG
// Menghapus data barang berdasarkan ID yang
// dikirim. Dilengkapi proteksi agar barang yang
// sudah dipakai transaksi penjualan tdk dihapus.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID dari URL (?id=...), default null jika tidak ada
$id = $_GET['id'] ?? null;
// Bersihkan ID agar aman dari SQL injection
$id = mysqli_real_escape_string($koneksi, $id);

// Cegah error foreign key: cek apakah barang masih dipakai di detail_penjualan
$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM detail_penjualan WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($cek);
$jml = (int)($row['jml'] ?? 0); // Jumlah detail penjualan yang memakai barang ini

// Jika masih ada yang memakai barang ini -> tolak hapus
if ($jml > 0) {
    echo "<script>alert('Gagal menghapus: barang masih terikat dengan transaksi penjualan. Hapus/ubah detail penjualan yang memakai barang ini terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}

// Jalankan query DELETE untuk menghapus barang
$hapus = mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

// Jika berhasil dihapus, kembali ke halaman index
if ($hapus) {
    header("Location: index.php");
    exit;
}

// Jika gagal, tampilkan pesan error
echo "<script>alert('Gagal menghapus data barang.'); window.location='index.php';</script>";
?>
