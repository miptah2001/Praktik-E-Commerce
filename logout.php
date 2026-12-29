<?php
// ============================================
// PROSES LOGOUT / KELUAR
// File ini menghapus seluruh session pengguna
// lalu mengarahkan kembali ke halaman login.
// ============================================

session_start();   // Memulai sesi (wajib untuk mengakses $_SESSION)
$_SESSION = [];    // Kosongkan semua data session
session_unset();   // Hapus variabel session yang aktif
session_destroy(); // Hancurkan sesi secara permanen

// Redirect ke halaman login setelah logout
header("Location: login.php");
exit;
?>
