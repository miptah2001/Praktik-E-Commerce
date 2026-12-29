<?php
// ============================================
// FILE KONEKSI DATABASE
// File ini menjadi pusat koneksi ke MySQL.
// Semua file lain meng-include file ini agar
// dapat menggunakan variabel $koneksi.
// ============================================

// ---- Konfigurasi kredensial database ----
$host = "localhost"; // Alamat server database (biasanya localhost)
$user = "root";      // Username database MySQL
$pass = "";          // Password database (kosong untuk XAMPP default)
$db   = "db_retail"; // Nama database yang digunakan

// ---- Membuat koneksi ke MySQL menggunakan mysqli ----
// mysqli_connect mengembalikan object koneksi atau FALSE jika gagal.
$koneksi = mysqli_connect($host, $user, $pass, $db);

// ---- Pengecekan koneksi ----
// Jika $koneksi bernilai FALSE berarti koneksi gagal, maka hentikan proses.
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
