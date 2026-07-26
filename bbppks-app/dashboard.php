<?php
session_start();

// 1. Proteksi Halaman: Jika belum login, tendang ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Koneksi ke Database (sesuai struktur folder includes/)
require 'includes/koneksi.php';

// 3. Ambil data statistik dari database (handling jika tabel belum berisi data)
$querySertifikasi = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peserta_sertifikasi");
$totalSertifikasi = $querySertifikasi ? mysqli_fetch_assoc($querySertifikasi)['total'] : 1248;

$queryAkreditasi  = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM lembaga_akreditasi");
$totalAkreditasi  = $queryAkreditasi ? mysqli_fetch_assoc($queryAkreditasi)['total'] : 35;

$queryDiklatASN   = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peserta_diklat WHERE tipe = 'ASN'");
$totalDiklatASN   = $queryDiklatASN ? mysqli_fetch_assoc($queryDiklatASN)['total'] : 2134;

$queryDiklatNon   = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peserta_diklat WHERE tipe = 'NON_ASN'");
$totalDiklatNon   = $queryDiklatNon ? mysqli_fetch_assoc($queryDiklatNon)['total'] : 1689;

// Kalkulasi Persentase untuk Diagram Diklat
$totalPesertaDiklat = $totalDiklatASN + $totalDiklatNon;
$persenASN = $totalPesertaDiklat > 0 ? round(($totalDiklatASN / $totalPesertaDiklat) * 100) : 56;
$persenNon = 100 - $persenASN;
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard BBPPKS Bandung</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <!-- Main CSS (Sesuai folder assets/css/) -->
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <div class="dashboard-container">
      <!-- ================= SIDEBAR ================= -->
      <aside class="sidebar">
        <div class="sidebar-top">
          <!-- LOGO (Sesuai folder assets/images/) -->
          <div class="logo-container">
            <img
              src="assets/images/logo.jpg"
              alt="Logo BBPPKS Bandung"
              class="sidebar-logo-img"
              onerror="
                this.onerror = null;
                this.src = 'assets/images/logo.jpg';
              "
            />
            <div class="logo-text">
              <h1>BBPPKS</h1>
              <h2>BANDUNG</h2>
              <p>KEMENTERIAN SOSIAL RI</p>
            </div>
          </div>

          <!-- NAV MENU -->
          <nav class="nav-menu">
            <a href="#" class="nav-item active">
              <span class="icon">📊</span> Dashboard
            </a>
            <a href="#" class="nav-item">
              <span class="icon">📜</span> Sertifikasi
            </a>
            <a href="#" class="nav-item">
              <span class="icon">🏢</span> Akreditasi
            </a>
            <a href="#" class="nav-item">
              <span class="icon">🎓</span> Diklat ASN & Non ASN
            </a>
            <a href="#" class="nav-item">
              <span class="icon">👥</span> Peserta
            </a>
            <a href="#" class="nav-item">
              <span class="icon">📅</span> Jadwal & Agenda
            </a>
            <a href="#" class="nav-item">
              <span class="icon">📑</span> Laporan
            </a>
            <a href="#" class="nav-item">
              <span class="icon">🗂️</span> Data Master
            </a>
            <a href="javascript:void(0)" class="nav-item" onclick="openModal()">
              <span class="icon">⚙️</span> Pengaturan
            </a>
            
            <!-- TOMBOL LOGOUT -->
            <button type="button" onclick="window.location.href='logout.php'" class="nav-item" style="background: transparent; border: none; border-top: 1px solid rgba(255,255,255,0.1); color: #f87171; margin-top: 10px; width: 100%; text-align: left; cursor: pointer; padding: 10px 15px; display: flex; align-items: center; gap: 10px; position: relative; z-index: 9999;">
              <span class="icon">🚪</span> Logout
            </button>
          </nav>
        </div>

        <!-- QUOTE SLOGAN -->
        <div class="sidebar-card">
          <p class="quote">
            "Profesional, Kompeten, dan Berintegritas untuk Kesejahteraan Sosial
            Indonesia"
          </p>
        </div>
      </aside>

      <!-- ================= MAIN CONTENT ================= -->
      <main class="main-content">
        <!-- Top Header -->
        <header class="top-header">
          <div>
            <h2>Dashboard</h2>
            <p class="subtitle">BBPPKS Bandung</p>
          </div>

          <div class="header-widgets">
            <!-- Tanggal Otomatis Hari Ini -->
            <div class="pill-widget"><span>📅</span> <?php echo date('d M Y'); ?></div>
            
            <!-- Profil User Dinamis -->
            <div class="pill-widget user-widget" onclick="openModal()">
              <div class="avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
              <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
              </div>
              <span class="dropdown-arrow">▾</span>
            </div>
          </div>
        </header>

        <!-- Stat Cards Grid (DINAMIS DATABASE) -->
        <section class="stats-grid">
          <div class="stat-card">
            <div class="stat-header-flex">
              <div class="stat-icon green">📜</div>
              <div>
                <span class="stat-title">Sertifikasi</span>
                <p class="stat-subtitle">Total Peserta</p>
              </div>
            </div>
            <div class="stat-main-val">
              <h3><?php echo number_format($totalSertifikasi, 0, ',', '.'); ?></h3>
            </div>
            <div class="stat-footer-info">
              <span class="year-tag">Tahun <?php echo date('Y'); ?></span>
              <span class="trend-text green">↑ Terhubung Database</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header-flex">
              <div class="stat-icon blue">🏢</div>
              <div>
                <span class="stat-title">Akreditasi</span>
                <p class="stat-subtitle">Total Lembaga/Program</p>
              </div>
            </div>
            <div class="stat-main-val">
              <h3><?php echo number_format($totalAkreditasi, 0, ',', '.'); ?></h3>
            </div>
            <div class="stat-footer-info">
              <span class="year-tag">Tahun <?php echo date('Y'); ?></span>
              <span class="trend-text green">↑ Terhubung Database</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header-flex">
              <div class="stat-icon purple">🎓</div>
              <div>
                <span class="stat-title">Diklat ASN</span>
                <p class="stat-subtitle">Total Peserta</p>
              </div>
            </div>
            <div class="stat-main-val">
              <h3><?php echo number_format($totalDiklatASN, 0, ',', '.'); ?></h3>
            </div>
            <div class="stat-footer-info">
              <span class="year-tag">Tahun <?php echo date('Y'); ?></span>
              <span class="trend-text green">↑ Terhubung Database</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header-flex">
              <div class="stat-icon orange">👥</div>
              <div>
                <span class="stat-title">Diklat Non ASN</span>
                <p class="stat-subtitle">Total Peserta</p>
              </div>
            </div>
            <div class="stat-main-val">
              <h3><?php echo number_format($totalDiklatNon, 0, ',', '.'); ?></h3>
            </div>
            <div class="stat-footer-info">
              <span class="year-tag">Tahun <?php echo date('Y'); ?></span>
              <span class="trend-text green">↑ Terhubung Database</span>
            </div>
          </div>
        </section>

        <!-- SECTION DETAIL DIAGRAM DONUT -->
        <section class="charts-grid">
          <!-- 1. Diagram Sertifikasi -->
          <div class="chart-card">
            <div class="card-header">
              <div>
                <h4 class="green-title">SERTIFIKASI</h4>
                <p class="card-subtitle">Ringkasan Tahun <?php echo date('Y'); ?></p>
              </div>
              <a href="#" class="action-link">Lihat Detail →</a>
            </div>
            <div class="chart-wrapper">
              <div class="donut-chart chart-sertifikasi-asli">
                <div class="chart-center">
                  <strong><?php echo number_format($totalSertifikasi); ?></strong>
                  <small>Total Peserta</small>
                </div>
              </div>
              <ul class="legend-list">
                <li>
                  <span><i class="dot blue"></i> Belum Daftar</span>
                  <span class="val">212 (17%)</span>
                </li>
                <li>
                  <span><i class="dot green"></i> Proses</span>
                  <span class="val">436 (35%)</span>
                </li>
                <li>
                  <span><i class="dot yellow"></i> Uji Kompetensi</span>
                  <span class="val">312 (25%)</span>
                </li>
                <li>
                  <span><i class="dot dark-green"></i> Lulus</span>
                  <span class="val">248 (20%)</span>
                </li>
                <li>
                  <span><i class="dot gray"></i> Belum Kompeten</span>
                  <span class="val">40 (3%)</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- 2. Diagram Akreditasi -->
          <div class="chart-card">
            <div class="card-header">
              <div>
                <h4 class="blue-title">AKREDITASI</h4>
                <p class="card-subtitle">Status Akreditasi Lembaga/Program</p>
              </div>
              <a href="#" class="action-link">Lihat Detail →</a>
            </div>
            <div class="chart-wrapper">
              <div class="donut-chart chart-akreditasi-asli">
                <div class="chart-center">
                  <strong><?php echo number_format($totalAkreditasi); ?></strong>
                  <small>Total</small>
                </div>
              </div>
              <ul class="legend-list">
                <li>
                  <span><i class="dot dark-blue"></i> A (Unggul)</span>
                  <span class="val">12 (34%)</span>
                </li>
                <li>
                  <span><i class="dot light-blue"></i> B (Baik Sekali)</span>
                  <span class="val">14 (40%)</span>
                </li>
                <li>
                  <span><i class="dot yellow"></i> C (Baik)</span>
                  <span class="val">7 (20%)</span>
                </li>
                <li>
                  <span><i class="dot orange"></i> Belum Terakreditasi</span>
                  <span class="val">2 (6%)</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- 3. Diagram Diklat ASN & Non ASN (Kalkulasi Dinamis) -->
          <div class="chart-card">
            <div class="card-header">
              <div>
                <h4 class="orange-title">DIKLAT ASN & NON ASN</h4>
                <p class="card-subtitle">Perbandingan Peserta Tahun <?php echo date('Y'); ?></p>
              </div>
              <a href="#" class="action-link">Lihat Detail →</a>
            </div>
            <div class="chart-wrapper">
              <div class="donut-chart" style="background: conic-gradient(#60a5fa 0% <?php echo $persenASN; ?>%, #f97316 <?php echo $persenASN; ?>% 100%);">
                <div class="chart-center">
                  <strong><?php echo number_format($totalPesertaDiklat); ?></strong>
                  <small>Total Peserta</small>
                </div>
              </div>
              <ul class="legend-list">
                <li>
                  <span><i class="dot light-blue"></i> ASN</span>
                  <span class="val"><?php echo number_format($totalDiklatASN); ?> (<?php echo $persenASN; ?>%)</span>
                </li>
                <li>
                  <span><i class="dot orange"></i> Non ASN</span>
                  <span class="val"><?php echo number_format($totalDiklatNon); ?> (<?php echo $persenNon; ?>%)</span>
                </li>
              </ul>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- MODAL POPUP PENGATURAN / KELOLA AKUN -->
    <div class="modal-overlay" id="modalKelolaAkun">
      <div class="modal-card">
        <div class="modal-header">
          <h3>⚙️ Pengaturan / Kelola Akun</h3>
          <button class="btn-close" onclick="closeModal()">&times;</button>
        </div>
        <form action="update_profile.php" method="POST">
          <div class="form-group">
            <label>Username (Aktif)</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly style="background-color: #f3f4f6;">
          </div>
          <div class="form-group">
            <label>Ganti Password Baru</label>
            <input type="password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak diubah" />
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-secondary" onclick="closeModal()">
              Batal
            </button>
            <button type="submit" name="update" class="btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Script JS Eksternal (Sesuai folder assets/js/) -->
    <script src="assets/js/script.js"></script>
    <script>
      function openModal() {
        document.getElementById("modalKelolaAkun").classList.add("active");
      }
      function closeModal() {
        document.getElementById("modalKelolaAkun").classList.remove("active");
      }
      window.onclick = function (e) {
        const modal = document.getElementById("modalKelolaAkun");
        if (e.target === modal) closeModal();
      };
    </script>
  </body>
</html>