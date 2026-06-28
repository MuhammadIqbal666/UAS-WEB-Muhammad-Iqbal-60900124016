<?php
// ============================================
// Middleware Autentikasi (Session)
// Include file ini di halaman yang perlu login
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * Cek apakah user sudah login.
 * Jika belum, redirect ke halaman login.
 */
function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}
/**
 * Mengecek status login (tanpa redirect).
 * Return true jika sudah login, false jika belum.
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>