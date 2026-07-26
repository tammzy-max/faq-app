<?php
session_start();
require 'includes/koneksi.php';

// Jika sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error_login = false;
$error_register = false;
$msg_error = "";

// ==========================================
// LOGIK PROSES LOGIN
// ==========================================
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];
            
            header("Location: dashboard.php");
            exit;
        }
    }
    $error_login = true;
}

// ==========================================
// LOGIK PROSES REGISTER (LANGSUNG AUTO-LOGIN KE DASHBOARD)
// ==========================================
if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nip      = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $username = mysqli_real_escape_string($koneksi, $_POST['reg_username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['reg_password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Cek Konfirmasi Password
    if ($password !== $confirm) {
        $error_register = true;
        $msg_error = "Konfirmasi password tidak cocok!";
    } else {
        // 2. Cek apakah username, email, atau NIP sudah terdaftar
        $check_duplicate = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username' OR email = '$email' OR nip = '$nip'");
        
        if (mysqli_num_rows($check_duplicate) > 0) {
            $error_register = true;
            $msg_error = "Username, Email, atau NIP/NIK sudah terdaftar!";
        } else {
            // 3. Hash Password & Simpan ke DB
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password, nama_lengkap, nip, email, role) 
                      VALUES ('$username', '$password_hash', '$nama', '$nip', '$email', 'Operator')";
            
            if (mysqli_query($koneksi, $query)) {
                // AUTO-LOGIN: Set session langsung & alihkan ke dashboard.php
                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['nama_lengkap'] = $nama;
                $_SESSION['role'] = 'Operator';

                header("Location: dashboard.php");
                exit;
            } else {
                $error_register = true;
                $msg_error = "Gagal mendaftar, terjadi kesalahan sistem!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - BBPPKS Bandung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

    <!-- TOP NAVBAR -->
    <header class="top-navbar">
        <a href="#" class="brand-logo-container">
            <img src="assets/images/logo.jpg" alt="Logo BBPPKS" onerror="this.onerror=null; this.src='assets/images/logo.jpg';">
            <div class="brand-text">
                <h1>BBPPKS BANDUNG</h1>
                <p>KEMENTERIAN SOSIAL RI</p>
            </div>
        </a>
        <a href="https://bbppksbandung.kemensos.go.id" target="_blank" class="nav-link-help">🌐 Web Resmi</a>
    </header>

    <!-- MAIN WRAPPER -->
    <div class="login-wrapper">
        <div class="banner-side">
            <div class="banner-content">
                <h2>Sistem Informasi & Manajemen Integrated</h2>
                <p>"Profesional, Kompeten, dan Berintegritas untuk Kesejahteraan Sosial Indonesia"</p>
            </div>
        </div>

        <div class="form-side">
            <div class="form-card <?= ($error_register) ? 'register-mode' : '' ?>" id="main-card">
                
                <!-- TAB BUTTONS -->
                <div class="auth-tabs">
                    <button type="button" class="tab-btn <?= (!$error_register) ? 'active' : '' ?>" id="tab-login-btn" onclick="switchTab('login')">Masuk</button>
                    <button type="button" class="tab-btn <?= ($error_register) ? 'active' : '' ?>" id="tab-reg-btn" onclick="switchTab('register')">Daftar Akun</button>
                </div>

                <!-- FORM 1: LOGIN -->
                <div id="login-form" class="form-content <?= (!$error_register) ? 'active' : '' ?>">
                    <div class="form-header">
                        <h3>Selamat Datang 👋</h3>
                        <p>Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    <?php if ($error_login) : ?>
                        <div class="alert-msg alert-error">⚠️ Username atau password salah!</div>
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
                </div>

                <!-- FORM 2: REGISTER -->
                <div id="register-form" class="form-content <?= ($error_register) ? 'active' : '' ?>">
                    <div class="form-header">
                        <h3>Buat Akun Baru 📝</h3>
                        <p>Lengkapi data diri Anda untuk pendaftaran</p>
                    </div>

                    <?php if ($error_register) : ?>
                        <div class="alert-msg alert-error">⚠️ <?= $msg_error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lengkap & Gelar</label>
                                <input type="text" name="nama_lengkap" required placeholder="Budi Santoso, S.ST">
                            </div>
                            <div class="form-group">
                                <label>NIP / NIK</label>
                                <input type="text" name="nip" required placeholder="1985xxxx xxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label>Username Baru</label>
                                <input type="text" name="reg_username" required placeholder="Buat username">
                            </div>
                            <div class="form-group">
                                <label>Email Aktif</label>
                                <input type="email" name="email" required placeholder="nama@email.com">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="reg_password" required placeholder="••••••••">
                            </div>
                            <div class="form-group">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="confirm_password" required placeholder="••••••••">
                            </div>
                        </div>
                        <button type="submit" name="register" class="btn-submit">Daftarkan Akun →</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
</body>
</html>