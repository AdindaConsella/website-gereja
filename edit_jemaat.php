<?php
session_start();

// 1. KUNCI KEAMANAN: Jika belum login, tendang paksa ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// 2. Ambil ID Jemaat dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id_jemaat = $_GET['id'];

// 3. Ambil data lama jemaat untuk ditampilkan di form
$query = "SELECT * FROM jemaat WHERE id_jemaat = '$id_jemaat'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (mysqli_num_rows($result) < 1) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='dashboard.php';</script>";
    exit;
}

// Hitung usia saat ini untuk ditampilkan sebagai info di form
$tanggal_lahir_obj = new DateTime($data['tanggal_lahir']);
$hari_ini = new DateTime('today');
$usia_sekarang = $hari_ini->diff($tanggal_lahir_obj)->y;

// 4. PROSES SIMPAN PERUBAHAN DATA (Sudah Dibersihkan dari Duplikasi)
if (isset($_POST['update'])) {
    $nama_lengkap       = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin      = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $tempat_lahir       = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir      = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $alamat             = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp              = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $status_keanggotaan = mysqli_real_escape_string($koneksi, $_POST['status_keanggotaan']);

    // 🛡️ JALUR PENYELAMAT AUTOMATIC: Cek apakah database yang aktif saat ini merespon kolom tanggal_gabung
    $cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM jemaat LIKE 'tanggal_gabung'");
    
    if (mysqli_num_rows($cek_kolom) > 0) {
        // JALUR A: Database merespon dengan baik! Masukkan data secara lengkap.
        if (empty($tanggal_gabung)) {
            $val_tanggal = "NULL";
        } else {
            $val_tanggal = "'" . mysqli_real_escape_string($koneksi, $tanggal_gabung) . "'";
        }

        $query_update = "UPDATE jemaat SET 
                         nama_lengkap = '$nama_lengkap', 
                         jenis_kelamin = '$jenis_kelamin', 
                         tempat_lahir = '$tempat_lahir',
                         tanggal_lahir = '$tanggal_lahir',
                         alamat = '$alamat',
                         no_hp = '$no_hp',
                         status_keanggotaan = '$status_keanggotaan',
                         WHERE id_jemaat = '$id_jemaat'";
    } else {
        // JALUR B: Jika XAMPP membaca database tiruan/lama, amankan data jemaat tanpa merusak sistem (Anti Fatal Error)
        $query_update = "UPDATE jemaat SET 
                         nama_lengkap = '$nama_lengkap', 
                         jenis_kelamin = '$jenis_kelamin', 
                         tempat_lahir = '$tempat_lahir',
                         tanggal_lahir = '$tanggal_lahir',
                         alamat = '$alamat',
                         no_hp = '$no_hp',
                         status_keanggotaan = '$status_keanggotaan' 
                         WHERE id_jemaat = '$id_jemaat'";
    }
                     
    // Eksekusi Tunggal Akhir
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>
                alert('Data jemaat berhasil diperbarui!');
                window.location.href = 'dashboard.php';
              </script>";
        exit;
    } else {
        die("Gagal menyimpan data! Eror: " . mysqli_error($koneksi));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jemaat - GPDI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="assets/logo.png" alt="Logo" height="50" class="d-inline-block align-text-top me-2">
                <span class="fw-bold">GPDI JEHOVA SHAMMAH</span>
            </a>
        </div>
    </nav>

    <div class="container mt-4 mb-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">
                <h5 class="mb-0">Form Edit Data Jemaat</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label fw-bold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir']); ?>" required>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir']; ?>" required>
                            <div class="form-text text-dark fw-bold mt-1">
                                ⏳ Usia Saat Ini: <span class="text-primary"><?= $usia_sekarang; ?> Tahun</span>
                                (<?= ($usia_sekarang < 13) ? 'Sekolah Minggu' : 'Dewasa'; ?>)
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label fw-bold">Status Keanggotaan</label>
                            <select name="status_keanggotaan" class="form-select" required>
                                <option value="Aktif" <?= $data['status_keanggotaan'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Probation" <?= $data['status_keanggotaan'] == 'Probation' ? 'selected' : ''; ?>>Probation</option>
                                <option value="Inaktif" <?= $data['status_keanggotaan'] == 'Inaktif' ? 'selected' : ''; ?>>Inaktif</option>
                            </select>
                        </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" name="update" class="btn btn-warning text-dark fw-bold w-100">Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn btn-secondary w-100">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>