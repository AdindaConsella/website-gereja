<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama         = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jk           = $_POST['jenis_kelamin'];
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tgl_lahir    = $_POST['tanggal_lahir'];
    $alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp        = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $status       = $_POST['status_keanggotaan'];

    // Query pelacak yang detail
    $query = "INSERT INTO jemaat (id_jemaat, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, status_keanggotaan) 
              VALUES (NULL, '$nama', '$jk', '$tempat_lahir', '$tgl_lahir', '$alamat', '$no_hp', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Berhasil Ditambahkan!'); window.location.href='dashboard.php';</script>";
        exit;
    } else {
        echo "<h3>--- PROGRESS GAGAL MENYIMPAN ---</h3>";
        echo "<b>Pesan Eror dari Database:</b> " . mysqli_error($koneksi) . "<br><br>";
        echo "<b>Isi Perintah SQL Anda:</b> " . $query;
        exit; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GPDI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8"><title>Tambah Jemaat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="assets/logo.png" alt="Logo" height="55" class="d-inline-block align-text-top me-2">
                <span>GPDI JEHOVA SHAMMAH</span>
            </a>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small d-none d-sm-inline">Halo, Sekretaris Gereja <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <a href="backup.php" class="btn btn-success btn-sm me-2">Backup Data</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Keluar</a>
            </div>
        </div>
    </nav>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white"><h5>Form Tambah Jemaat</h5></div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                    <div class="mb-3"><label>Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
                    <div class="row mb-3">
                        <div class="col"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" required></div>
                        <div class="col"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control" required></textarea></div>
                    <div class="mb-3"><label>No HP</label><input type="text" name="no_hp" class="form-control" required></div>
                    <div class="mb-3"><label>Status Keanggotaan</label><select name="status_keanggotaan" class="form-select"><option value="Aktif">Aktif</option><option value="Probation">Probation</option><option value="Inaktif">Inaktif</option></select></div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Data</button>
                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>