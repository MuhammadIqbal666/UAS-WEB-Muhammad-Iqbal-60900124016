<?php
// ============================================
// Proses Login
// Menerima POST dari form login
// Verifikasi ke database, set session
// ============================================
session_start();
include '../config/database.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan sanitasi input
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
    // Validasi input tidak kosong
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = 'Username dan password harus diisi!';
        header('Location: ../login.php');
        exit();
    }
    // Query ke database
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) == 1) {
        // Login berhasil
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        // Redirect ke dashboard
        header('Location: ../layanan.php');
        exit();
    } else {
        // Login gagal
        $_SESSION['login_error'] = 'Username atau password salah!';
        header('Location: ../login.php');
        exit();
    }
} else {
    // Jika bukan POST, redirect ke login
    header('Location: ../login.php');
    exit();
}
?>