<?php
// ============================================
// Proses CRUD Data Pasien
// action: tambah, edit, hapus
// ============================================
session_start();
include '../config/database.php';
// Cek autentikasi
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {
    // ==========================================
    // CREATE - Tambah Data Pasien Baru
    // ==========================================
    case 'tambah':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama          = mysqli_real_escape_string($conn, trim($_POST['nama']));
            $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
            $poli          = mysqli_real_escape_string($conn, $_POST['poli']);
            $status        = mysqli_real_escape_string($conn, $_POST['status']);
            // Validasi input
            if (empty($nama) || empty($jenis_kelamin) || empty($poli)) {
                $_SESSION['error'] = 'Semua field harus diisi!';
                header('Location: ../layanan.php?page=pendaftaran');
                exit();
            }
            // Generate nomor antrean otomatis (A001, A002, dst.)
            $query_last = "SELECT antrean FROM pasien ORDER BY id DESC LIMIT 1";
            $result_last = mysqli_query($conn, $query_last);
            if (mysqli_num_rows($result_last) > 0) {
                $last = mysqli_fetch_assoc($result_last);
                $num = intval(substr($last['antrean'], 1)) + 1;
            } else {
                $num = 1;
            }
            $antrean = 'A' . str_pad($num, 3, '0', STR_PAD_LEFT);
            // Insert ke database
            $query = "INSERT INTO pasien (antrean, nama, jenis_kelamin, poli, status) 
                      VALUES ('$antrean', '$nama', '$jenis_kelamin', '$poli', '$status')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['success'] = "Data pasien <strong>$nama</strong> berhasil ditambahkan dengan antrean <strong>$antrean</strong>!";
            } else {
                $_SESSION['error'] = 'Gagal menambahkan data pasien: ' . mysqli_error($conn);
            }
            header('Location: ../layanan.php?page=pasien');
            exit();
        }
        break;
    // ==========================================
    // UPDATE - Edit Data Pasien
    // ==========================================
    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id            = intval($_POST['id']);
            $nama          = mysqli_real_escape_string($conn, trim($_POST['nama']));
            $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
            $poli          = mysqli_real_escape_string($conn, $_POST['poli']);
            $status        = mysqli_real_escape_string($conn, $_POST['status']);
            // Validasi input
            if (empty($nama) || empty($jenis_kelamin) || empty($poli)) {
                $_SESSION['error'] = 'Semua field harus diisi!';
                header('Location: ../layanan.php?page=pendaftaran&edit=' . $id);
                exit();
            }
            // Update database
            $query = "UPDATE pasien SET 
                        nama = '$nama', 
                        jenis_kelamin = '$jenis_kelamin', 
                        poli = '$poli', 
                        status = '$status' 
                      WHERE id = $id";
            if (mysqli_query($conn, $query)) {
                $_SESSION['success'] = "Data pasien <strong>$nama</strong> berhasil diperbarui!";
            } else {
                $_SESSION['error'] = 'Gagal memperbarui data pasien: ' . mysqli_error($conn);
            }
            header('Location: ../layanan.php?page=pasien');
            exit();
        }
        break;
    // ==========================================
    // DELETE - Hapus Data Pasien
    // ==========================================
    case 'hapus':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            // Ambil nama pasien untuk pesan konfirmasi
            $q = mysqli_query($conn, "SELECT nama FROM pasien WHERE id = $id");
            $p = mysqli_fetch_assoc($q);
            $nama = $p ? $p['nama'] : 'Pasien';
            // Hapus dari database
            $query = "DELETE FROM pasien WHERE id = $id";
            if (mysqli_query($conn, $query)) {
                $_SESSION['success'] = "Data pasien <strong>$nama</strong> berhasil dihapus!";
            } else {
                $_SESSION['error'] = 'Gagal menghapus data pasien: ' . mysqli_error($conn);
            }
        }
        header('Location: ../layanan.php?page=pasien');
        exit();
        break;
    default:
        header('Location: ../layanan.php');
        exit();
}
?>