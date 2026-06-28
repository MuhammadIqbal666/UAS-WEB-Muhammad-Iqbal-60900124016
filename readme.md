# 🏥 Sistem Informasi RSUD Syekh Yusuf Gowa

> **UTS Pemrograman Web — Semester 4**  
> Aplikasi web full-stack untuk manajemen data pasien rumah sakit.

---

## 📋 Deskripsi Proyek

Proyek ini merupakan tugas Ujian Akhir Semester (UAS) mata kuliah **Pemrograman Web** pada Semester 4. Aplikasi web ini adalah sistem informasi untuk **RSUD Syekh Yusuf Gowa** yang memiliki fitur manajemen data pasien lengkap dengan operasi CRUD, autentikasi login berbasis session, dan antarmuka modern yang responsif.

---

## ✨ Fitur Utama

| No | Fitur | Keterangan |
|----|-------|------------|
| 1 | **Landing Page** | Halaman beranda dengan hero section, statistik, tentang kami, dan layanan unggulan |
| 2 | **Halaman Login** | Autentikasi pengguna terkoneksi database MySQL dengan manajemen session |
| 3 | **Dashboard** | Ringkasan statistik data pasien (total, menunggu, selesai) |
| 4 | **Jadwal Dokter** | Tabel informasi jadwal praktik dokter spesialis |
| 5 | **Data Pasien (CRUD)** | Tabel data pasien dengan fitur Tambah, Lihat, Edit, dan Hapus |
| 6 | **Pendaftaran Pasien** | Formulir pendaftaran pasien baru dengan nomor antrean otomatis |
| 7 | **Logout** | Menghapus session dan kembali ke halaman beranda |

---

## 📌 Elemen Website yang Digunakan

| Elemen | Lokasi |
|--------|--------|
| Paragraf `<p>` | Landing Page, Dashboard, semua halaman |
| Header `<header>` | Semua halaman |
| Footer `<footer>` | Semua halaman |
| Heading `<h1>` - `<h3>` | Semua halaman |
| Gambar `<img>` | Landing Page (logo, hero), Login, Dashboard |
| Link `<a>` | Navigasi di semua halaman |
| Formulir `<form>` | Halaman Login, Pendaftaran & Edit Pasien |
| Tabel `<table>` | Data Pasien, Jadwal Dokter |
| **JavaScript** | Validasi form, konfirmasi hapus, toast notifikasi, hamburger menu |
| **Database MySQL** | Tabel `users` (login) dan `pasien` (CRUD) |
| **Session PHP** | Manajemen login/logout, flash messages |
| **CRUD** | Create, Read, Update, Delete data pasien |

---

## 🛠️ Teknologi yang Digunakan

- **HTML5** — Struktur dan semantik halaman web
- **CSS3** — Styling modern (Poppins font, CSS Variables, Flexbox, Grid, animasi)
- **JavaScript** — Validasi form, konfirmasi hapus, notifikasi, interaksi UI
- **PHP** — Backend server-side (koneksi database, session, CRUD)
- **MySQL** — Database penyimpanan data (via XAMPP / phpMyAdmin)

---

## 🚀 Cara Menjalankan Proyek

### Prasyarat
- [XAMPP](https://www.apachefriends.org/) sudah terinstall di komputer
- Browser modern (Chrome, Firefox, Edge, dll.)

### Langkah-langkah

#### 1. Salin Folder Proyek ke XAMPP

Salin seluruh folder **`UTS WEB`** ke dalam direktori `htdocs` milik XAMPP:

```
C:\xampp\htdocs\UTS WEB\
```

> Atau buat **symbolic link** / shortcut jika folder sudah berada di lokasi lain.

#### 2. Jalankan XAMPP

1. Buka **XAMPP Control Panel**
2. Klik tombol **Start** pada modul **Apache**
3. Klik tombol **Start** pada modul **MySQL**
4. Pastikan kedua modul berstatus **running** (berwarna hijau)

#### 3. Import Database

1. Buka browser dan akses **phpMyAdmin**:
   ```
   http://localhost/phpmyadmin
   ```
2. Klik tab **Import** di bagian atas
3. Klik **Choose File** dan pilih file:
   ```
   UTS WEB/db_rsud.sql
   ```
4. Klik tombol **Import** di bagian bawah
5. Tunggu hingga muncul pesan **"Import has been successfully finished"**

> File SQL ini akan secara otomatis membuat database `db_rsud` beserta tabel `users` dan `pasien` dengan data awal.

#### 4. Akses Website

Buka browser dan akses:

```
http://localhost/UTS%20WEB/index.php
```

#### 5. Login ke Dashboard

Gunakan kredensial berikut untuk masuk ke sistem:

| Field | Nilai |
|-------|-------|
| **Username** | `admin` |
| **Password** | `admin123` |

Setelah login berhasil, Anda akan diarahkan ke halaman **Dashboard** di mana Anda dapat:
- Melihat statistik data pasien
- Melihat jadwal dokter
- Menambah, mengedit, dan menghapus data pasien

---

## 📂 Struktur Direktori Proyek

```
UTS WEB/
├── config/
│   ├── database.php          # Konfigurasi koneksi MySQL
│   └── auth.php              # Middleware cek session login
├── css/
│   └── style.css             # Stylesheet modern (Poppins, animasi, responsif)
├── js/
│   └── script.js             # JavaScript (validasi, notifikasi, interaksi)
├── proses/
│   ├── proses_login.php      # Backend proses login (verifikasi + session)
│   └── proses_pasien.php     # Backend CRUD pasien (tambah/edit/hapus)
├── resource/
│   └── rsud-*.png            # Logo RSUD Syekh Yusuf Gowa
├── public/
│   └── *.png                 # Screenshot output halaman
├── index.php                 # Landing Page (Beranda)
├── login.php                 # Halaman Login
├── layanan.php               # Dashboard + CRUD Data Pasien
├── logout.php                # Proses Logout (destroy session)
├── db_rsud.sql               # File SQL untuk setup database
├── index.html                # [Arsip] Landing Page versi HTML statis
├── login.html                # [Arsip] Login versi HTML statis
├── layanan.html              # [Arsip] Layanan versi HTML statis
└── README.md                 # Dokumentasi proyek (file ini)
```

---

## 🗄️ Struktur Database

### Database: `db_rsud`

#### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT (PK, AI) | ID unik user |
| `username` | VARCHAR(50) | Username untuk login |
| `password` | VARCHAR(255) | Password user |
| `nama_lengkap` | VARCHAR(100) | Nama lengkap user |
| `created_at` | TIMESTAMP | Waktu dibuat |

#### Tabel `pasien`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT (PK, AI) | ID unik pasien |
| `antrean` | VARCHAR(10) | Nomor antrean (auto: A001, A002, ...) |
| `nama` | VARCHAR(100) | Nama lengkap pasien |
| `jenis_kelamin` | ENUM | Laki-laki / Perempuan |
| `poli` | VARCHAR(50) | Poli tujuan |
| `status` | ENUM | Menunggu / Sedang Diperiksa / Selesai |
| `created_at` | TIMESTAMP | Waktu pendaftaran |

---

## 📸 Output / Screenshot

### 1. Landing Page
![Landing Page](public/landing-page.png)

### 2. Halaman Login
![Halaman Login](public/login.png)

### 3. Halaman Layanan — Jadwal Dokter
![Jadwal Dokter](public/layanan-1.png)

### 4. Halaman Layanan — Data Pasien
![Data Pasien](public/layanan-2.png)

### 5. Halaman Layanan — Formulir Pendaftaran
![Formulir Pendaftaran](public/layanan-3.png)

---

## 👤 Tentang

Proyek ini dibuat untuk memenuhi kriteria akademik tugas **UTS Pemrograman Web Semester 4**.

---

*© 2026 RSUD Syekh Yusuf Gowa — Sistem Informasi Rumah Sakit*

## ❓ Jawaban Pertanyaan UTS
### 1. Apakah proyek Anda menggunakan session atau cookie untuk menyimpan data login? Sebutkan data apa saja yang disimpan!
Proyek ini menggunakan **Session PHP** (`$_SESSION`) untuk menyimpan data login pengguna. Session dipilih karena data disimpan di sisi server sehingga lebih aman dibandingkan cookie yang tersimpan di sisi client.
**Data yang disimpan dalam session:**
|
 Variabel Session 
|
 Isi Data 
|
 Keterangan 
|
|
-----------------
|
----------
|
------------
|
|
`$_SESSION['user_id']`
|
 ID user dari database (misal: 
`1`
) 
|
 Digunakan untuk mengidentifikasi user yang sedang login 
|
|
`$_SESSION['username']`
|
 Username (misal: 
`admin`
) 
|
 Digunakan untuk referensi akun 
|
|
`$_SESSION['nama_lengkap']`
|
 Nama lengkap user (misal: 
`Administrator RSUD`
) 
|
 Ditampilkan di dashboard header sebagai nama pengguna 
|
Session dimulai saat login berhasil di file `proses/proses_login.php` (baris 30-32) dan dihapus saat logout di file `logout.php` (baris 4-5) menggunakan `session_unset()` dan `session_destroy()`.
---
### 2. Berapa jumlah tabel pada database yang digunakan dalam aplikasi web Anda? Jelaskan secara singkat fungsi dari masing-masing tabel tersebut!
Database `db_rsud` memiliki **2 (dua) tabel**, yaitu:
|
 No 
|
 Nama Tabel 
|
 Fungsi 
|
|
----
|
------------
|
--------
|
|
 1 
|
**
`users`
**
|
 Menyimpan data akun pengguna untuk keperluan 
**
autentikasi login
**
. Tabel ini berisi kolom 
`id`
, 
`username`
, 
`password`
, 
`nama_lengkap`
, dan 
`created_at`
. Data dalam tabel ini digunakan saat proses verifikasi login untuk mencocokkan username dan password yang diinput oleh pengguna. 
|
|
 2 
|
**
`pasien`
**
|
 Menyimpan data pasien untuk keperluan 
**
operasi CRUD
**
 (Create, Read, Update, Delete). Tabel ini berisi kolom 
`id`
, 
`antrean`
, 
`nama`
, 
`jenis_kelamin`
, 
`poli`
, 
`status`
, dan 
`created_at`
. Data pasien ditampilkan dalam bentuk tabel di halaman dashboard dan dapat ditambah, diedit, maupun dihapus oleh admin. 
|
---
### 3. Jelaskan satu proses dalam proyek Anda yang melibatkan pengolahan data pada tabel database dan tuliskan letak (nama file dan baris kode) dari proses tersebut!
**Proses: Tambah Data Pasien Baru (CREATE)**
Ketika admin mengisi formulir pendaftaran pasien dan menekan tombol "Simpan Data", data dikirim melalui metode POST ke file backend untuk diproses dan disimpan ke database.
**Letak:** File `proses/proses_pasien.php`, **baris 23-59** (case `'tambah'`).
**Alur proses:**
1. **Baris 25-28** — Data dari formulir (nama, jenis kelamin, poli, status) diterima dan disanitasi menggunakan `mysqli_real_escape_string()` untuk mencegah SQL injection.
2. **Baris 31-35** — Dilakukan validasi input untuk memastikan semua field terisi. Jika ada yang kosong, akan menampilkan pesan error.
3. **Baris 37-46** — Sistem men-generate nomor antrean secara otomatis. Query `SELECT antrean FROM pasien ORDER BY id DESC LIMIT 1` mengambil antrean terakhir, lalu menambahkan 1 untuk menghasilkan nomor baru (misal: A005 → A006).
4. **Baris 48-50** — Data dimasukkan ke tabel `pasien` menggunakan query `INSERT INTO pasien (antrean, nama, jenis_kelamin, poli, status) VALUES (...)`.
5. **Baris 52-58** — Jika berhasil, pesan sukses disimpan ke session (`$_SESSION['success']`), lalu user di-redirect kembali ke halaman data pasien.
```php
// proses/proses_pasien.php - Baris 48-50
$query = "INSERT INTO pasien (antrean, nama, jenis_kelamin, poli, status) 
          VALUES ('$antrean', '$nama', '$jenis_kelamin', '$poli', '$status')";
```
---
### 4. Apa kendala yang Anda hadapi selama pengerjaan proyek ini?
Beberapa kendala yang dihadapi selama pengerjaan proyek ini antara lain:
1. **Koneksi Database dengan PHP** — Awalnya mengalami kesulitan dalam mengkonfigurasi koneksi `mysqli` ke MySQL melalui XAMPP, terutama dalam memastikan nama database, username, dan password sudah benar serta modul MySQL sudah berjalan di XAMPP Control Panel.
2. **Manajemen Session untuk Login** — Memahami alur kerja session PHP memerlukan pemahaman yang baik tentang bagaimana `session_start()`, `$_SESSION`, `session_unset()`, dan `session_destroy()` bekerja. Kendala muncul ketika session tidak terbaca di halaman lain karena lupa memanggil `session_start()` di awal file.
3. **Membuat CRUD yang Lengkap** — Implementasi fitur edit (UPDATE) memerlukan logika tambahan untuk mengambil data dari database berdasarkan ID, mengisi formulir secara otomatis dengan data yang ada, dan mengirimkan kembali data yang telah diubah ke database.
4. **Desain Responsif CSS** — Menyesuaikan layout agar tampil baik di berbagai ukuran layar (desktop, tablet, mobile) memerlukan penggunaan media queries dan pengaturan flexbox/grid yang tepat, terutama untuk sidebar dashboard dan tabel data.
---
### 5. Jelaskan secara singkat satu proses dalam proyek Anda yang menggunakan JavaScript, dan tuliskan letak (nama file dan baris kode) dari proses tersebut!
**Proses: Konfirmasi Hapus Data Pasien**
Ketika admin menekan tombol "Hapus" pada salah satu baris data pasien di tabel, JavaScript akan menampilkan dialog konfirmasi (`confirm()`) yang menanyakan apakah admin yakin ingin menghapus data tersebut. Jika admin menekan "OK", data akan dihapus. Jika admin menekan "Cancel", proses hapus dibatalkan dan halaman tetap di posisi semula.
**Letak:** File `js/script.js`, **baris 128-140** (bagian "6. KONFIRMASI HAPUS").
```javascript
// js/script.js - Baris 131-139
const deleteLinks = document.querySelectorAll('.btn-delete');
deleteLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
        const nama = this.getAttribute('data-nama') || 'pasien ini';
        const konfirmasi = confirm('Apakah Anda yakin ingin menghapus data ' + nama + '?\n\nData yang dihapus tidak dapat dikembalikan!');
        if (!konfirmasi) {
            e.preventDefault();
        }
    });
});
```
**Penjelasan alur:**
1. **Baris 131** — JavaScript mengambil semua elemen tombol hapus yang memiliki class `.btn-delete` menggunakan `querySelectorAll`.
2. **Baris 132-133** — Untuk setiap tombol, ditambahkan event listener `click`.
3. **Baris 134** — Nama pasien diambil dari atribut `data-nama` pada tombol.
4. **Baris 135** — Fungsi `confirm()` menampilkan dialog konfirmasi dengan nama pasien.
5. **Baris 136-137** — Jika user menekan "Cancel" (konfirmasi = false), `e.preventDefault()` mencegah browser mengikuti link hapus, sehingga data tidak jadi dihapus.
---
### 6. Tuliskan link GitHub proyek Anda!
🔗 **GitHub Repository:**  
[https://github.com/MuhammadIqbal666/uts-pemograman-web](https://github.com/MuhammadIqbal666/uts-pemograman-web)