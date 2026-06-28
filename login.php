<?php
// Start session
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: layanan.php');
    exit();
}

// Ambil pesan error dari session (jika ada)
$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Informasi RSUD Syekh Yusuf Gowa - Akses dashboard untuk staf dan admin rumah sakit.">
    <title>Login Sistem - RSUD Syekh Yusuf Gowa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

    <!-- Dekorasi Background -->
    <div class="login-decoration">
        <div class="deco-circle deco-1"></div>
        <div class="deco-circle deco-2"></div>
    </div>

    <!-- Login Card -->
    <div class="login-card">
        <div class="login-header">
            <img src="resource/rsud-syekh-yusuf-gowa-logo-png_seeklogo-656431.png" alt="Logo RSUD Syekh Yusuf Gowa" class="login-logo">
            <h2>Login Sistem</h2>
            <p>Masukkan kredensial Anda untuk mengakses dashboard</p>
        </div>

        <!-- Alert Error -->
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger" id="alertError">
            <span>⚠️</span> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="proses/proses_login.php" method="POST" id="loginForm">
            <div class="form-group-login">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="form-group-login">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn-login" id="btnLogin">Masuk</button>
        </form>

        <div class="login-footer">
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
