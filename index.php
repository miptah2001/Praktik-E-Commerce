<?php
// ============================================
// HALAMAN AWAL (INDEX)
// Saat user membuka root aplikasi, langsung
// diarahkan (redirect) ke halaman dashboard.
// ============================================

// Redirect (pindah halaman) ke dashboard/index.php
header("Location: /retail/dashboard/index.php");
exit; // Menghentikan eksekusi script setelah redirect
?>
