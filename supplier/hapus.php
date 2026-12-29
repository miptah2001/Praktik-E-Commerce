<?php 
// ============================================
// HAPUS SUPPLIER
// Menghapus data supplier berdasarkan ID yang
// dikirim. Dilengkapi proteksi agar supplier
// yang sedang dipakai barang tidak bisa dihapus.
// ============================================

require_once __DIR__ . '/../config/koneksi.php'; // Koneksi database

// Ambil ID dari URL (?id=...), default null jika tidak ada
$id = $_GET['id'] ?? null;
// Bersihkan ID agar aman dari SQL injection
$id = mysqli_real_escape_string($koneksi, $id);

// Cegah error foreign key: cek apakah supplier masih dipakai di tabel barang
$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM barang WHERE id_supplier='$id'");
$row = mysqli_fetch_assoc($cek);
$jml = (int)($row['jml'] ?? 0); // Jumlah barang yang memakai supplier ini

// Jika masih ada barang yang memakai supplier -> tolak hapus
if ($jml > 0) {
    echo "<script>alert('Gagal menghapus: supplier masih terikat dengan data barang. Hapus/ubah barang yang memakai supplier ini terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}

// Jalankan query DELETE untuk menghapus supplier
$hapus = mysqli_query($koneksi, "DELETE FROM supplier WHERE id_supplier='$id'");

// Jika berhasil dihapus, kembali ke halaman index
if ($hapus) {
    header("Location: index.php");
    exit;
}

// Jika gagal, tampilkan pesan error
echo "<script>alert('Gagal menghapus data supplier.'); window.location='index.php';</script>";
?>
