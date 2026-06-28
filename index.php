<?php
// Start session untuk cek status login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RSUD Syekh Yusuf Gowa - Rumah Sakit Umum Daerah Kabupaten Gowa, Sulawesi Selatan. Pelayanan kesehatan prima dan profesional.">
    <title>RSUD Syekh Yusuf Gowa - Beranda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ======================== HEADER ======================== -->
    <header class="main-header" id="mainHeader">
        <div class="header-container">
            <a href="index.php" class="header-brand">
                <img src="resource/rsud-syekh-yusuf-gowa-logo-png_seeklogo-656431.png" alt="Logo RSUD Syekh Yusuf Gowa" class="logo">
                <span class="brand-text">RSUD Syekh Yusuf</span>
            </a>
            <nav class="navbar" id="mainNav">
                <ul>
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="layanan.php" class="btn-nav">Dashboard</a></li>
                        <li><a href="logout.php" class="btn-nav btn-outline">Keluar</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn-nav">Masuk</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <button class="hamburger" id="hamburger" aria-label="Menu navigasi">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- ======================== HERO SECTION ======================== -->
    <section class="hero-section" id="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">
                Selamat Datang di<br>
                <span class="highlight">RSUD Syekh Yusuf Gowa</span>
            </h1>
            <p class="hero-subtitle">
                Kami berkomitmen memberikan pelayanan kesehatan yang prima, profesional, 
                dan ramah bagi seluruh masyarakat Kabupaten Gowa dan sekitarnya.
            </p>
            <div class="hero-buttons">
                <a href="#layanan" class="btn btn-primary-hero">Lihat Layanan</a>
                <?php if ($isLoggedIn): ?>
                    <a href="layanan.php" class="btn btn-secondary-hero">Buka Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary-hero">Masuk Sistem</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-decoration">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
        </div>
    </section>

    <!-- ======================== STATISTIK ======================== -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3 class="stat-number">150+</h3>
                    <p class="stat-label">Tenaga Medis</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">12</h3>
                    <p class="stat-label">Poliklinik</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">10K+</h3>
                    <p class="stat-label">Pasien per Tahun</p>
                </div>
                <div class="stat-item">
                    <h3 class="stat-number">24/7</h3>
                    <p class="stat-label">Layanan IGD</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================== TENTANG KAMI ======================== -->
    <section id="tentang" class="tentang-section">
        <div class="container">
            <div class="section-header">
                <h2>Tentang Kami</h2>
                <div class="section-line"></div>
            </div>
            <div class="tentang-grid">
                <div class="tentang-image">
                    <img src="resource/rsud-syekh-yusuf-gowa-logo-png_seeklogo-656431.png" alt="Logo RSUD Syekh Yusuf Gowa">
                </div>
                <div class="tentang-text">
                    <h3>Rumah Sakit Umum Daerah Kabupaten Gowa</h3>
                    <p>
                        RSUD Syekh Yusuf Gowa merupakan rumah sakit umum daerah milik Pemerintah Kabupaten Gowa, 
                        Sulawesi Selatan. Rumah sakit ini dinamai berdasarkan tokoh penyebar agama Islam di wilayah 
                        Gowa, yaitu <strong>Syekh Yusuf al-Makassari</strong>, seorang ulama besar yang dikenal 
                        luas di nusantara.
                    </p>
                    <p>
                        Sebagai rumah sakit rujukan utama di Kabupaten Gowa, kami menyediakan berbagai layanan 
                        kesehatan mulai dari pelayanan rawat jalan, rawat inap, instalasi gawat darurat, hingga 
                        berbagai poliklinik spesialis yang didukung oleh tenaga medis profesional dan peralatan 
                        medis modern.
                    </p>
                    <a href="#layanan" class="btn-primary-sm">Lihat Layanan Kami →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================== LAYANAN UNGGULAN ======================== -->
    <section id="layanan" class="layanan-section">
        <div class="container">
            <div class="section-header">
                <h2>Layanan Unggulan</h2>
                <div class="section-line"></div>
                <p class="section-subtitle">Kami menyediakan berbagai layanan kesehatan berkualitas tinggi untuk masyarakat</p>
            </div>
            <div class="layanan-grid">
                <div class="layanan-card">
                    <div class="card-icon">🏥</div>
                    <h3>Poliklinik Umum</h3>
                    <p>
                        Pelayanan kesehatan umum dengan dokter berpengalaman untuk pemeriksaan rutin, 
                        konsultasi kesehatan, dan penanganan berbagai penyakit umum secara komprehensif.
                    </p>
                    <a href="login.php">Selengkapnya →</a>
                </div>
                <div class="layanan-card">
                    <div class="card-icon">👶</div>
                    <h3>Poliklinik Anak</h3>
                    <p>
                        Layanan kesehatan khusus anak dengan dokter spesialis anak yang berpengalaman 
                        dalam menangani berbagai kondisi kesehatan pada anak-anak dan balita.
                    </p>
                    <a href="login.php">Selengkapnya →</a>
                </div>
                <div class="layanan-card">
                    <div class="card-icon">💊</div>
                    <h3>Penyakit Dalam</h3>
                    <p>
                        Penanganan penyakit dalam oleh dokter spesialis berpengalaman, meliputi diagnosa 
                        dan terapi penyakit organ dalam dengan peralatan medis yang modern.
                    </p>
                    <a href="login.php">Selengkapnya →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================== FOOTER ======================== -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <img src="resource/rsud-syekh-yusuf-gowa-logo-png_seeklogo-656431.png" alt="Logo RSUD" class="footer-logo">
                    <h3>RSUD Syekh Yusuf Gowa</h3>
                    <p>Memberikan pelayanan kesehatan terbaik untuk masyarakat Kabupaten Gowa dan sekitarnya dengan standar mutu tinggi.</p>
                </div>
                <div class="footer-col">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                        <li><a href="#layanan">Layanan</a></li>
                        <li><a href="login.php">Masuk Sistem</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Hubungi Kami</h4>
                    <ul>
                        <li>📍 Jl. Dr. Wahidin Sudirohusodo, Sungguminasa, Gowa</li>
                        <li>📞 (0411) 123-4567</li>
                        <li>✉️ info@rsud-gowa.go.id</li>
                        <li>🕐 Senin - Sabtu, 08.00 - 16.00 WITA</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 RSUD Syekh Yusuf Gowa. Semua Hak Dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
