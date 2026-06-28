<?php
// ============================================
// Halaman Layanan & Dashboard
// Protected: Harus login untuk mengakses
// Fitur: Jadwal Dokter, CRUD Data Pasien, Pendaftaran
// ============================================

include 'config/auth.php';
cekLogin(); // Redirect ke login.php jika belum login
include 'config/database.php';

// Halaman aktif saat ini
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Ambil pesan sukses/error dari session
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error   = isset($_SESSION['error'])   ? $_SESSION['error']   : '';
unset($_SESSION['success'], $_SESSION['error']);

// Jika mode edit, ambil data pasien
$editData = null;
if (isset($_GET['edit'])) {
    $editId    = intval($_GET['edit']);
    $editQuery = mysqli_query($conn, "SELECT * FROM pasien WHERE id = $editId");
    $editData  = mysqli_fetch_assoc($editQuery);
    $page      = 'pendaftaran'; // Pindah ke halaman form
}

// Ambil semua data pasien untuk tabel
$pasienQuery = mysqli_query($conn, "SELECT * FROM pasien ORDER BY id DESC");
$totalPasien = mysqli_num_rows($pasienQuery);

// Hitung statistik
$menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pasien WHERE status='Menunggu'"))['total'];
$diperiksa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pasien WHERE status='Sedang Diperiksa'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pasien WHERE status='Selesai'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Layanan RSUD Syekh Yusuf Gowa - Manajemen data pasien, jadwal dokter, dan pendaftaran.">
    <title>Dashboard - RSUD Syekh Yusuf Gowa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">

    <!-- ======================== TOAST NOTIFICATIONS ======================== -->
    <?php if (!empty($success) || !empty($error)): ?>
    <div class="toast-container">
        <?php if (!empty($success)): ?>
        <div class="toast toast-success">
            <span>✅</span>
            <span><?= $success ?></span>
            <button class="toast-close">&times;</button>
        </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
        <div class="toast toast-error">
            <span>❌</span>
            <span><?= htmlspecialchars($error) ?></span>
            <button class="toast-close">&times;</button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- ======================== DASHBOARD HEADER ======================== -->
    <header class="dashboard-header">
        <div class="dashboard-header-inner">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="btn-sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
                <a href="index.php" class="dashboard-brand">
                    <img src="resource/rsud-syekh-yusuf-gowa-logo-png_seeklogo-656431.png" alt="Logo RSUD">
                    <span>RSUD Syekh Yusuf</span>
                </a>
            </div>
            <div class="dashboard-user">
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></div>
                    <div class="user-role">Administrator</div>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)) ?>
                </div>
            </div>
        </div>
    </header>

    <!-- ======================== LAYOUT: SIDEBAR + MAIN ======================== -->
    <div class="dashboard-container">

        <!-- ======== SIDEBAR ======== -->
        <aside class="sidebar" id="sidebar">
            <nav>
                <ul class="sidebar-menu">
                    <li class="sidebar-label">Menu Utama</li>
                    <li>
                        <a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
                            <span class="menu-icon">📊</span> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="?page=jadwal" class="<?= $page == 'jadwal' ? 'active' : '' ?>">
                            <span class="menu-icon">📅</span> Jadwal Dokter
                        </a>
                    </li>
                    <li>
                        <a href="?page=pasien" class="<?= $page == 'pasien' ? 'active' : '' ?>">
                            <span class="menu-icon">👥</span> Data Pasien
                        </a>
                    </li>
                    <li>
                        <a href="?page=pendaftaran" class="<?= $page == 'pendaftaran' ? 'active' : '' ?>">
                            <span class="menu-icon">📝</span> Pendaftaran
                        </a>
                    </li>
                    <li class="sidebar-divider"></li>
                    <li class="sidebar-label">Lainnya</li>
                    <li>
                        <a href="index.php">
                            <span class="menu-icon">🏠</span> Beranda
                        </a>
                    </li>
                    <li>
                        <a href="logout.php" class="menu-danger">
                            <span class="menu-icon">🚪</span> Keluar
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- ======== MAIN CONTENT ======== -->
        <main class="main-content">

            <!-- ==========================================
                 PAGE: DASHBOARD
                 ========================================== -->
            <div class="content-section <?= $page == 'dashboard' ? 'active' : '' ?>" id="section-dashboard">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Selamat datang di sistem informasi RSUD Syekh Yusuf Gowa</p>

                <!-- Welcome Card -->
                <div class="welcome-card">
                    <h2>Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>! 👋</h2>
                    <p>Selamat datang di dashboard. Gunakan menu di samping untuk mengelola data pasien, melihat jadwal dokter, dan melakukan pendaftaran pasien baru.</p>
                </div>

                <!-- Stats Cards -->
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <h3><?= $totalPasien ?></h3>
                        <p>Total Pasien</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⏳</div>
                        <h3><?= $menunggu ?></h3>
                        <p>Menunggu</p>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <h3><?= $selesai ?></h3>
                        <p>Selesai</p>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 PAGE: JADWAL DOKTER
                 ========================================== -->
            <div class="content-section <?= $page == 'jadwal' ? 'active' : '' ?>" id="section-jadwal">
                <h1 class="page-title">Jadwal Praktik Dokter</h1>
                <p class="page-subtitle">Informasi jadwal praktik dokter spesialis di RSUD Syekh Yusuf Gowa</p>

                <div class="jadwal-table-container">
                    <div class="table-header">
                        <h3>📅 Jadwal Minggu Ini</h3>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dokter</th>
                                <th>Spesialisasi</th>
                                <th>Hari</th>
                                <th>Jam Praktik</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>dr. Ahmad Salim, Sp.PD</strong></td>
                                <td>Penyakit Dalam</td>
                                <td>Senin - Rabu</td>
                                <td>08.00 - 12.00</td>
                                <td><span class="badge badge-success">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>dr. Siti Aminah, Sp.A</strong></td>
                                <td>Spesialis Anak</td>
                                <td>Selasa &amp; Kamis</td>
                                <td>10.00 - 14.00</td>
                                <td><span class="badge badge-success">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>drg. Ratna Dewi</strong></td>
                                <td>Dokter Gigi</td>
                                <td>Senin - Jumat</td>
                                <td>09.00 - 13.00</td>
                                <td><span class="badge badge-success">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><strong>dr. Budi Santoso, Sp.OG</strong></td>
                                <td>Obstetri &amp; Ginekologi</td>
                                <td>Rabu &amp; Jumat</td>
                                <td>08.00 - 11.00</td>
                                <td><span class="badge badge-warning">Cuti</span></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><strong>dr. Hasan Basri, Sp.B</strong></td>
                                <td>Bedah Umum</td>
                                <td>Senin &amp; Kamis</td>
                                <td>13.00 - 16.00</td>
                                <td><span class="badge badge-success">Aktif</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==========================================
                 PAGE: DATA PASIEN (READ + DELETE)
                 ========================================== -->
            <div class="content-section <?= $page == 'pasien' ? 'active' : '' ?>" id="section-pasien">
                <h1 class="page-title">Data Antrean Pasien</h1>
                <p class="page-subtitle">Kelola data pasien yang terdaftar di sistem</p>

                <div class="table-container">
                    <div class="table-header">
                        <h3>👥 Daftar Pasien (<?= $totalPasien ?> data)</h3>
                        <a href="?page=pendaftaran" class="btn-add">+ Tambah Pasien</a>
                    </div>
                    <table class="data-table" id="tablePasien">
                        <thead>
                            <tr>
                                <th>Antrean</th>
                                <th>Nama Pasien</th>
                                <th>Jenis Kelamin</th>
                                <th>Poli Tujuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($totalPasien > 0): ?>
                                <?php 
                                // Reset pointer karena sudah dipakai untuk count
                                mysqli_data_seek($pasienQuery, 0);
                                while ($row = mysqli_fetch_assoc($pasienQuery)): 
                                    // Tentukan class badge berdasarkan status
                                    $badgeClass = 'badge-info';
                                    if ($row['status'] == 'Selesai') $badgeClass = 'badge-success';
                                    if ($row['status'] == 'Menunggu') $badgeClass = 'badge-warning';
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($row['antrean']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                                    <td><?= htmlspecialchars($row['poli']) ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                                    <td>
                                        <div class="action-group">
                                            <a href="?page=pendaftaran&edit=<?= $row['id'] ?>" class="btn-action btn-edit">✏️ Edit</a>
                                            <a href="proses/proses_pasien.php?action=hapus&id=<?= $row['id'] ?>" 
                                               class="btn-action btn-delete" 
                                               data-nama="<?= htmlspecialchars($row['nama']) ?>">
                                                🗑️ Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">📋</div>
                                            <p>Belum ada data pasien. <a href="?page=pendaftaran">Tambah pasien baru →</a></p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==========================================
                 PAGE: PENDAFTARAN (CREATE / UPDATE)
                 ========================================== -->
            <div class="content-section <?= $page == 'pendaftaran' ? 'active' : '' ?>" id="section-pendaftaran">
                <h1 class="page-title"><?= $editData ? 'Edit Data Pasien' : 'Pendaftaran Pasien Baru' ?></h1>
                <p class="page-subtitle"><?= $editData ? 'Perbarui informasi data pasien yang sudah terdaftar' : 'Isi formulir di bawah untuk mendaftarkan pasien baru' ?></p>

                <div class="form-card">
                    <h3><?= $editData ? '✏️ Formulir Edit Pasien — ' . htmlspecialchars($editData['antrean']) : '📝 Formulir Pendaftaran' ?></h3>

                    <form action="proses/proses_pasien.php?action=<?= $editData ? 'edit' : 'tambah' ?>" 
                          method="POST" 
                          id="pasienForm">

                        <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                        <?php endif; ?>

                        <!-- Nama Lengkap -->
                        <div class="form-row">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" 
                                   placeholder="Masukkan nama lengkap pasien"
                                   value="<?= $editData ? htmlspecialchars($editData['nama']) : '' ?>" 
                                   required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-row">
                            <label>Jenis Kelamin</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki" 
                                           <?= ($editData && $editData['jenis_kelamin'] == 'Laki-laki') ? 'checked' : '' ?> required>
                                    Laki-laki
                                </label>
                                <label>
                                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                                           <?= ($editData && $editData['jenis_kelamin'] == 'Perempuan') ? 'checked' : '' ?>>
                                    Perempuan
                                </label>
                            </div>
                        </div>

                        <!-- Poli Tujuan -->
                        <div class="form-row">
                            <label for="poli">Poli Tujuan</label>
                            <select id="poli" name="poli" required>
                                <option value="">-- Pilih Poli --</option>
                                <option value="Poli Umum"  <?= ($editData && $editData['poli'] == 'Poli Umum')  ? 'selected' : '' ?>>Poli Umum</option>
                                <option value="Poli Anak"  <?= ($editData && $editData['poli'] == 'Poli Anak')  ? 'selected' : '' ?>>Poli Anak</option>
                                <option value="Poli Dalam" <?= ($editData && $editData['poli'] == 'Poli Dalam') ? 'selected' : '' ?>>Poli Dalam</option>
                                <option value="Poli Gigi"  <?= ($editData && $editData['poli'] == 'Poli Gigi')  ? 'selected' : '' ?>>Poli Gigi</option>
                                <option value="Poli Bedah" <?= ($editData && $editData['poli'] == 'Poli Bedah') ? 'selected' : '' ?>>Poli Bedah</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="form-row">
                            <label for="status">Status</label>
                            <select id="status" name="status" required>
                                <option value="Menunggu"          <?= ($editData && $editData['status'] == 'Menunggu')          ? 'selected' : '' ?>>Menunggu</option>
                                <option value="Sedang Diperiksa"  <?= ($editData && $editData['status'] == 'Sedang Diperiksa')  ? 'selected' : '' ?>>Sedang Diperiksa</option>
                                <option value="Selesai"           <?= ($editData && $editData['status'] == 'Selesai')           ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <?= $editData ? '💾 Perbarui Data' : '💾 Simpan Data' ?>
                            </button>
                            <button type="reset" class="btn-reset">🔄 Reset</button>
                            <?php if ($editData): ?>
                            <a href="?page=pasien" class="btn-reset" style="text-align:center;">❌ Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <!-- ======================== DASHBOARD FOOTER ======================== -->
    <footer class="dashboard-footer">
        <p>&copy; 2026 RSUD Syekh Yusuf Gowa. Sistem Informasi Rumah Sakit.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
