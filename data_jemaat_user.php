<?php
// Halaman ini bersifat publik/untuk user, jadi tidak perlu tendang paksa dengan session cek admin
include 'koneksi.php';

// 1. PENGATURAN PENCARIAN & FILTER KATEGORI
$kata_kunci = "";
$filter_status = "";
$filter_kategori = "";

$where_clauses = [];

if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $kata_kunci = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $where_clauses[] = "nama_lengkap LIKE '%$kata_kunci%'";
}

if (isset($_GET['status']) && $_GET['status'] != '') {
    $filter_status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $where_clauses[] = "status_keanggotaan = '$filter_status'";
}

// Menyusun Query Utama
$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

$query = "SELECT * FROM jemaat $where_sql ORDER BY id_jemaat DESC";
$result = mysqli_query($koneksi, $query);

// 2. HITUNG STATISTIK UNTUK LAPORAN RINGKAS (USER VIEW)
$total_jemaat = 0;
$total_aktif = 0;
$total_inaktif = 0;
$total_sekolah_minggu = 0;
$total_dewasa = 0;

// Tampung data ke array dulu agar bisa dihitung statistiknya secara akurat sebelum dirender ke tabel
$jemaat_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Hitung Usia & Kategori secara real-time
    $tanggal_lahir = new DateTime($row['tanggal_lahir']);
    $hari_ini = new DateTime('today');
    $usia = $hari_ini->diff($tanggal_lahir)->y;
    $kategori = ($usia < 13) ? 'Sekolah Minggu' : 'Dewasa';
    
    $row['usia'] = $usia;
    $row['kategori'] = $kategori;
    
    // Proses filter kategori via PHP (karena kategori tidak ada di kolom database)
    if (isset($_GET['kategori']) && $_GET['kategori'] != '') {
        if ($kategori != $_GET['kategori']) {
            continue; // Lewati jika tidak sesuai filter kategori yang dipilih user
        }
    }

    $jemaat_list[] = $row;
    
    // Hitung counter laporan statistik
    $total_jemaat++;
    if ($row['status_keanggotaan'] == 'Aktif') {
        $total_aktif++;
    } else {
        $total_inaktif++;
    }

    if ($kategori == 'Sekolah Minggu') {
        $total_sekolah_minggu++;
    } else {
        $total_dewasa++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Keanggotaan Jemaat - GPdI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
        }
        .navbar-custom {
            background-color: #243757;
        }
        .card-stat {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-3px);
        }
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 25px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/logo.png" alt="Logo" height="50" class="me-2">
                <span class="fw-bold tracking-wide">GPdI JEHOVA SHAMMAH</span>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3 me-2">Kembali ke Beranda</a>
                <a href="login.php" class="btn btn-primary btn-sm rounded-pill px-3">Portal Admin</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-dark text-white p-3 shadow-sm">
                    <small class="text-white-50">Total Jemaat Terdata</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_jemaat; ?> <span class="fs-6 fw-normal">Jiwa</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-success text-white p-3 shadow-sm">
                    <small class="text-white-50">Jemaat Aktif</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_aktif; ?> <span class="fs-6 fw-normal">Jiwa</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-primary text-white p-3 shadow-sm">
                    <small class="text-white-50">Kategori Dewasa</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_dewasa; ?> <span class="fs-6 fw-normal">Jiwa</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-info text-dark p-3 shadow-sm">
                    <small class="text-dark-50">Kategori Sekolah Minggu</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_sekolah_minggu; ?> <span class="fs-6 fw-normal">Jiwa</span></h3>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 p-3" style="border-radius: 12px;">
            <form action="" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama jemaat..." value="<?= htmlspecialchars($kata_kunci); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="Aktif" <?= $filter_status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Inaktif" <?= $filter_status == 'Inaktif' ? 'selected' : ''; ?>>Inaktif</option>
                        <option value="Simpatisan" <?= $filter_status == 'Simpatisan' ? 'selected' : ''; ?>>Simpatisan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        <option value="Dewasa" <?= isset($_GET['kategori']) && $_GET['kategori'] == 'Dewasa' ? 'selected' : ''; ?>>Dewasa</option>
                        <option value="Sekolah Minggu" <?= isset($_GET['kategori']) && $_GET['kategori'] == 'Sekolah Minggu' ? 'selected' : ''; ?>>Sekolah Minggu</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid gap-1 d-flex">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    <a href="data_jemaat_user.php" class="btn btn-outline-danger">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Daftar Informasi Informasi Jemaat</h5>
                <span class="badge bg-secondary py-2 px-3 rounded-pill">Hasil Filter: <?= count($jemaat_list); ?> Orang</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th style="width: 10%">ID Jemaat</th>
                            <th style="width: 25%">Nama Lengkap</th>
                            <th style="width: 10%">L/P</th>
                            <th style="width: 15%">Kategori Usia</th>
                            <th style="width: 15%">No. Telepon</th>
                            <th style="width: 12%">Tanggal Gabung</th>
                            <th style="width: 13%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($jemaat_list) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    Data jemaat tidak ditemukan atau tidak sesuai kriteria filter.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($jemaat_list as $row): ?>
                            <tr>
                                <td class="fw-bold text-primary">JM-<?= sprintf("%03d", $row['id_jemaat']); ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <?= $row['jenis_kelamin'] == 'Laki-laki' ? 'L' : 'P'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['kategori'] == 'Sekolah Minggu'): ?>
                                        <span class="badge bg-info text-dark px-2.5 py-1.5 rounded">👦 Sekolah Minggu (<?= $row['usia']; ?> Thn)</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary px-2.5 py-1.5 rounded">🧔 Dewasa (<?= $row['usia']; ?> Thn)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($row['no_hp']); ?></td>
                                <td class="small">
                                    <?= isset($row['tanggal_gabung']) && $row['tanggal_gabung'] != '0000-00-00' ? date('d-m-Y', strtotime($row['tanggal_gabung'])) : '<span class="text-muted">-</span>'; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $row['status_keanggotaan'] == 'Aktif' ? 'success' : ($row['status_keanggotaan'] == 'Probation' ? 'warning' : 'danger'); ?> rounded-pill px-3 py-1">
                                        <?= htmlspecialchars($row['status_keanggotaan']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>