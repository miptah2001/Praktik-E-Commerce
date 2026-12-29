<?php
// ============================================
// HALAMAN LOGIN
// File ini menangani proses autentikasi user
// (verifikasi username & password) sebelum
// mengizinkan akses ke dalam sistem.
// ============================================

session_start(); // Mulai sesi agar bisa menyimpan data login
include 'config/koneksi.php'; // Sertakan koneksi database

// Jika kedapatan sudah login, langsung lempar ke dashboard
// (mencegah user membuka halaman login saat sudah aktif)
if (isset($_SESSION['login'])) {
    header("Location: dashboard/index.php");
    exit;
}

// Proses hanya berjalan jika tombol "proses_login" dikirim (form disubmit)
if (isset($_POST['proses_login'])) {
    // Ambil input username & bersihkan dari karakter spesial agar aman dari SQL injection
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Mencocokkan data admin langsung di tabel users
    // Catatan: password disimpan plain text (belum di-hash)
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");
    
    // Jika ditemukan tepat 1 baris data yang cocok -> login berhasil
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query); // Ambil data user sebagai array asosiatif
        
        // Daftarkan session pengguna untuk dipakai di seluruh halaman
        $_SESSION['login'] = true;          // Penanda bahwa user sudah login
        $_SESSION['id_user'] = $row['id_user'];     // Simpan ID user
        $_SESSION['username'] = $row['username'];   // Simpan username
        $_SESSION['nama'] = $row['nama_lengkap'];   // Simpan nama lengkap (dipakai di navbar)
        
        // Redirect ke dashboard setelah berhasil login
        header("Location: dashboard/index.php");
        exit;
    } else {
        // Jika tidak ada yang cocok, tampilkan pesan error
        $error = "Username atau Password Admin Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SISPIL RETAIL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0b5d3b 0%, #198754 45%, #2e9e6b 100%);
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        /* ====== BLOB DEKORATIF ====== */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.35;
            animation: float 8s ease-in-out infinite;
        }
        .blob-1 {
            width: 380px; height: 380px;
            background: #34d07f;
            top: -80px; left: -80px;
        }
        .blob-2 {
            width: 300px; height: 300px;
            background: #0b5d3b;
            bottom: -60px; right: -60px;
            animation-delay: -4s;
        }
        .blob-3 {
            width: 200px; height: 200px;
            background: #7ee2a8;
            top: 20%; right: 12%;
            animation-delay: -2s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        /* ====== GRID HALUS ====== */
        .grid-overlay {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* ====== KARTU LOGIN ====== */
        .login-card {
            width: 900px;
            max-width: 100%;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.35);
            display: flex;
            position: relative;
            z-index: 10;
            animation: fadeUp 0.8s ease;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Panel kiri - branding */
        .brand-panel {
            width: 45%;
            background: linear-gradient(160deg, #0b5d3b, #198754 60%, #23a167);
            color: #fff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-panel .logo-badge {
            width: 70px; height: 70px;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.4);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 25px;
            backdrop-filter: blur(4px);
        }
        .brand-panel h2 {
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        .brand-panel p {
            opacity: 0.9;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .brand-panel .feature-list { list-style: none; padding: 0; }
        .brand-panel .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 0.9rem;
            opacity: 0.92;
        }
        .brand-panel .feature-list i {
            width: 26px; height: 26px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* Panel kanan - form */
        .form-panel {
            width: 55%;
            padding: 50px 45px;
        }
        .form-panel .form-title {
            font-weight: 800;
            color: #14532d;
            font-size: 1.6rem;
            margin-bottom: 5px;
        }
        .form-panel .form-sub {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group-custom .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #198754;
            font-size: 1.1rem;
            z-index: 2;
        }
        .input-group-custom input {
            width: 100%;
            padding: 13px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #f9fafb;
            transition: all 0.3s ease;
            outline: none;
        }
        .input-group-custom input:focus {
            border-color: #198754;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.12);
        }
        .input-group-custom label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.1rem;
            z-index: 2;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: #198754; }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0b5d3b, #198754);
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.3);
            margin-top: 6px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(25, 135, 84, 0.4);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login i { margin-right: 8px; }

        .alert-custom {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .footer-text {
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.8rem;
            margin-top: 20px;
            position: relative;
            z-index: 10;
        }

        /* ====== RESPONSIF ====== */
        @media (max-width: 768px) {
            .brand-panel { display: none; }
            .form-panel { width: 100%; padding: 40px 30px; }
            .login-card { width: 420px; }
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="grid-overlay"></div>

    <div class="login-card">
        <!-- Panel kiri: Branding -->
        <div class="brand-panel">
            <div class="logo-badge"><i class="bi bi-shop-window"></i></div>
            <h2>SISPIL<br>RETAIL</h2>
            <p>Sistem Informasi Penjualan dan Inventaris untuk mengelola barang, penjualan, dan pelanggan dalam satu aplikasi.</p>
            <ul class="feature-list">
                <li><i class="bi bi-box-seam"></i> Manajemen Barang & Stok</li>
                <li><i class="bi bi-cart-check"></i> Transaksi Penjualan</li>
                <li><i class="bi bi-people"></i> Data Pelanggan & Supplier</li>
                <li><i class="bi bi-graph-up-arrow"></i> Laporan Lengkap</li>
            </ul>
        </div>

        <!-- Panel kanan: Form -->
        <div class="form-panel">
            <h3 class="form-title">Selamat Datang </h3>
            <p class="form-sub">Silakan masuk untuk mengakses sistem</p>

            <?php if(isset($error)) : ?>
                <div class="alert-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= $error; ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group-custom">
                    <label for="username">Username</label>
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required autocomplete="off">
                </div>
                <div class="input-group-custom">
                    <label for="password">Password</label>
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <button type="submit" name="proses_login" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>

    <div class="footer-text">© <?= date('Y'); ?> SISPIL RETAIL &mdash; Sistem Informasi Retail</div>

    <script>
        function togglePassword(fieldId, btn) {
            var input = document.getElementById(fieldId);
            var icon = btn.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.className = "bi bi-eye-slash";
            } else {
                input.type = "password";
                icon.className = "bi bi-eye";
            }
        }
    </script>
</body>
</html>
