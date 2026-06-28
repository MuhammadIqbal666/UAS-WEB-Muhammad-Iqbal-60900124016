<?php
// ============================================
// Proses Logout
// Menghapus semua data session dan redirect
// ============================================
session_start();
session_unset();
session_destroy();
// Redirect ke halaman beranda
header('Location: index.php');
exit();
?>