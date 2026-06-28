<?php
// ============================================
// Konfigurasi Koneksi Database MySQL
// Server: XAMPP (localhost)
// ============================================
$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'db_rsud';
// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $dbname);
// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
// Set charset ke UTF-8 untuk karakter Indonesia
mysqli_set_charset($conn, "utf8");
?>