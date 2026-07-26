<?php
session_start(); // 1. TAMBAHKAN INI di baris paling atas
require 'includes/koneksi.php';

$pesan = "";

if (isset($_POST['register'])) {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password     = $_POST['password'];

    // --- TAMBAHAN 1: Cek Username & Email ---
    $cekUser  = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    $cekEmail = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($cekUser) > 0) {
        // Notif jika Username sudah ada
        $pesan = "<p style='color: red;'>❌ Username sudah digunakan! Silakan pilih username lain.</p>";
    } elseif (mysqli_num_rows($cekEmail) > 0) {
        // --- TAMBAHAN 2: Notif jika Email/Gmail sudah ada ---
        $pesan = "<p style='color: red;'>❌ Email ini sudah terdaftar! Gunakan email lain.</p>";
    } else {
        // Enkripsi password
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Simpan data
        $query = "INSERT INTO users (username, password, nama_lengkap, email) 
                  VALUES ('$username', '$passwordHash', '$nama_lengkap', '$email')";

        if (mysqli_query($koneksi, $query)) {
            // --- TAMBAHAN 3: Set Session & Langsung Redirect ke Dashboard ---
            $_SESSION['login'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['nama_lengkap'] = $nama_lengkap;

            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "<p style='color: red;'>❌ Gagal mendaftar: " . mysqli_error($koneksi) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - BBPPKS Bandung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #1e293b; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 32px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 100%; max-width: 360px; }
        .card h2 { margin: 0 0 8px 0; color: #0f172a; text-align: center; }
        .card p.sub { text-align: center; color: #64748b; font-size: 0.85rem; margin-bottom: 20px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; color: #334155; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 0.9rem; }
        button { width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 0.95rem; margin-top: 10px; }
        button:hover { background: #1d4ed8; }
        .login-link { text-align: center; margin-top: 16px; font-size: 0.85rem; color: #64748b; }
        .login-link a { color: #2563eb; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Buat Akun Baru</h2>
        <p class="sub">Isi data di bawah untuk langsung masuk</p>
        
        <?php echo $pesan; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required placeholder="Contoh: Budi Santoso">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="budi@bbppks.go.id">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Username unik">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Password">
            </div>

            <button type="submit" name="register">Daftar & Masuk Dashboard</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>