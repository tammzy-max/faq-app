<?php
session_start();
require 'includes/koneksi.php';

// Jika sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = false;
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BBPPKS Bandung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        html, body { 
            height: 100%;
            width: 100%;
            overflow: hidden; /* Mencegah scroll yang tidak perlu */
            background: #0f172a; 
            color: #334155; 
        }

        /* Top Bar Minimalis Transparan */
        .top-navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 20;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo-container img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }

        .brand-text h1 { font-size: 1.1rem; color: #fff; font-weight: 800; line-height: 1; }
        .brand-text p { font-size: 0.65rem; color: #38bdf8; font-weight: 700; letter-spacing: 0.5px; margin-top: 3px; }

        .nav-link-help {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: color 0.2s;
        }
        .nav-link-help:hover { color: #38bdf8; }

        /* MAIN WRAPPER: GAMBAR GEDUNG FULLSCREEN */
        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
            /* Foto Gedung Penuh di Seluruh Latar Belakang Layar Laptop */
            background: linear-gradient(
                            rgba(15, 23, 42, 0.45), 
                            rgba(15, 23, 42, 0.45)
                        ), 
                        url('assets/images/gedung.png') center center / cover no-repeat !important;
        }

        /* SISI KIRI: SLOGAN (HANYA MENGAPUNG DI ATAS FOTO GEDUNG) */
        .banner-side {
            flex: 1.2;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 60px;
            color: white;
            z-index: 2;
        }

        .banner-content {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(8px);
            padding: 28px 32px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            max-width: 500px;
        }

        .banner-content h2 { font-size: 2rem; font-weight: 800; line-height: 1.25; margin-bottom: 10px; color: #ffffff; }
        .banner-content p { font-size: 0.92rem; color: #cbd5e1; line-height: 1.6; }

        /* SISI KANAN: FORM TRANSPARAN SEHINGGA FOTO GEDUNG TETAP KELIHATAN */
        .form-side {
            flex: 1;
            background: transparent !important; /* DIBUAT TRANSPARAN BIAR BLOK PUTIH HILANG */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            z-index: 2;
            margin-top: 40px;
        }

        /* HANYA KOTAK FORM LOGIN YANG BERWARNA PUTIH MELAYANG */
        .form-card {
            width: 100%;
            max-width: 380px;
            background: rgba(255, 255, 255, 0.95); /* Efek Putih Bersih Melayang */
            backdrop-filter: blur(15px);
            padding: 36px 32px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .form-header { margin-bottom: 24px; text-align: left; }
        .form-header h3 { font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
        .form-header p { font-size: 0.88rem; color: #64748b; }

        .form-group { margin-bottom: 18px; text-align: left; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 6px; color: #334155; }
        .form-group input { 
            width: 100%; 
            padding: 12px 14px; 
            border: 1.5px solid #e2e8f0; 
            border-radius: 10px; 
            font-size: 0.9rem; 
            transition: all 0.2s;
            outline: none;
            background: #f8fafc;
        }
        .form-group input:focus { 
            border-color: #2563eb; 
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12); 
        }

        .btn-submit { 
            width: 100%; 
            padding: 13px; 
            background: #2563eb; 
            color: white; 
            border: none; 
            border-radius: 10px; 
            font-weight: 700; 
            cursor: pointer; 
            font-size: 0.95rem; 
            transition: all 0.2s ease;
            margin-top: 6px;
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
        }
        .btn-submit:hover { 
            background: #1d4ed8; 
            transform: translateY(-1px);
        }

        .error-msg { 
            background: #fef2f2; 
            color: #ef4444; 
            padding: 12px; 
            border-radius: 10px; 
            font-size: 0.85rem; 
            margin-bottom: 18px; 
            border-left: 4px solid #ef4444;
            font-weight: 600;
        }

        .register-link { 
            text-align: center; 
            margin-top: 22px; 
            font-size: 0.85rem; 
            color: #64748b; 
        }
        .register-link a { color: #2563eb; text-decoration: none; font-weight: 700; }
        .register-link a:hover { text-decoration: underline; }

        /* STYLING UNTUK RESPANSIF HP */
        @media (max-width: 850px) {
            .banner-side { display: none !important; }
            
            .form-side {
                margin-top: 0 !important;
                width: 100% !important;
            }

            .form-card {
                max-width: 330px !important;
                padding: 28px 22px !important;
            }

            .top-navbar {
                padding: 12px 20px !important;
            }
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR MINIMALIS -->
    <header class="top-navbar">
        <a href="#" class="brand-logo-container">
            <img src="assets/images/logo.jpg" alt="Logo BBPPKS" onerror="this.onerror=null; this.src='assets/images/logo.jpg';">
            <div class="brand-text">
                <h1>BBPPKS BANDUNG</h1>
                <p>KEMENTERIAN SOSIAL RI</p>
            </div>
        </a>
        <a href="https://bbppksbandung.kemensos.go.id" target="_blank" class="nav-link-help">🌐 Bantuan / Web Resmi</a>
    </header>

    <!-- MAIN LOGIN WRAPPER -->
    <div class="login-wrapper">
        <!-- SISI KIRI: BANNER ILUSTRASI MELEKAT DI ATAS BACKGROUND GEDUNG -->
        <div class="banner-side">
            <div class="banner-content">
                <h2>Sistem Informasi & Manajemen Integrated</h2>
                <p>"Profesional, Kompeten, dan Berintegritas untuk Kesejahteraan Sosial Indonesia"</p>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN MELAYANG DI ATAS BACKGROUND GEDUNG -->
        <div class="form-side">
            <div class="form-card">
                <div class="form-header">
                    <h3>Selamat Datang 👋</h3>
                    <p>Silakan masuk dengan akun terdaftar Anda</p>
                </div>
                
                <?php if ($error) : ?>
                    <div class="error-msg">⚠️ Username atau password salah!</div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Masukkan username" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>
                    <button type="submit" name="login" class="btn-submit">Masuk ke Sistem →</button>
                </form>

                <div class="register-link">
                    Belum memiliki akun? <a href="register.php">Daftar Akun Baru</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>