<?php
session_start();

// 1. KUNCI KEAMANAN: Jika belum login, tendang paksa ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 2. PENGATURAN PENCARIAN & FILTER KATEGORI/STATUS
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

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

// Query Utama mengambil data jemaat
$query = "SELECT * FROM jemaat $where_sql ORDER BY id_jemaat DESC";
$result = mysqli_query($koneksi, $query);

// 3. PROSES DATA & HITUNG STATISTIK UNTUK LAPORAN LIVE
$total_jemaat = 0;
$total_aktif = 0;
$total_inaktif = 0;
$total_sekolah_minggu = 0;
$total_dewasa = 0;

$jemaat_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Perhitungan Usia & Kategori Otomatis Berbasis Waktu
    $tanggal_lahir = new DateTime($row['tanggal_lahir']);
    $hari_ini = new DateTime('today');
    $usia = $hari_ini->diff($tanggal_lahir)->y;
    $kategori = ($usia < 13) ? 'Sekolah Minggu' : 'Dewasa';
    
    $row['usia'] = $usia;
    $row['kategori'] = $kategori;
    
    // Filter Kategori via PHP
    if (isset($_GET['kategori']) && $_GET['kategori'] != '') {
        if ($kategori != $_GET['kategori']) {
            continue; 
        }
    }

    $jemaat_list[] = $row;
    
    // Counter Laporan Ringkas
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
    <title>Dashboard Admin - GPDI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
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
<body class="bg-light">

    <!-- NAVBAR UTAMA -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4 py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <img src="assets/logo.png" alt="Logo" height="50" class="d-inline-block align-text-top me-2">
                <span class="fw-bold">GPDI JEHOVA SHAMMAH</span>
            </a>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small d-none d-sm-inline">Halo, Sekretaris Gereja <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <a href="backup.php" class="btn btn-success btn-sm me-2 rounded-pill px-3">Backup Data</a>
                <a href="logout.php" class="btn btn-danger btn-sm rounded-pill px-3">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <!-- ✨ BAGIAN 1: LAPORAN LIVE STATISTIK KATEGORI & STATUS (BARU) -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-dark text-white p-3 shadow-sm">
                    <small class="text-white-50">Total Jemaat</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_jemaat; ?> <span class="fs-6 fw-normal">Orang</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-success text-white p-3 shadow-sm">
                    <small class="text-white-50">Jemaat Aktif</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_aktif; ?> <span class="fs-6 fw-normal">Orang</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-primary text-white p-3 shadow-sm">
                    <small class="text-white-50">Kategori Dewasa</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_dewasa; ?> <span class="fs-6 fw-normal">Orang</span></h3>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-info text-dark p-3 shadow-sm">
                    <small class="text-dark-50">Kategori Sekolah Minggu</small>
                    <h3 class="fw-bold mb-0 mt-1"><?= $total_sekolah_minggu; ?> <span class="fs-6 fw-normal">Orang</span></h3>
                </div>
            </div>
        </div>

        <!-- ✨ BAGIAN 2: PENCARIAN & FILTER DATA INTERAKTIF (BARU) -->
        <div class="card border-0 shadow-sm mb-4 p-3" style="border-radius: 12px;">
            <form action="" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama jemaat atau kata kunci..." value="<?= htmlspecialchars($kata_kunci); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status Keanggotaan --</option>
                        <option value="Aktif" <?= $filter_status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Inaktif" <?= $filter_status == 'Inaktif' ? 'selected' : ''; ?>>Inaktif</option>
                        <option value="Simpatisan" <?= $filter_status == 'Simpatisan' ? 'selected' : ''; ?>>Simpatisan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">-- Semua Kategori Usia --</option>
                        <option value="Dewasa" <?= isset($_GET['kategori']) && $_GET['kategori'] == 'Dewasa' ? 'selected' : ''; ?>>Dewasa</option>
                        <option value="Sekolah Minggu" <?= isset($_GET['kategori']) && $_GET['kategori'] == 'Sekolah Minggu' ? 'selected' : ''; ?>>Sekolah Minggu</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-secondary w-100">🔍 Filter</button>
                    <a href="dashboard.php" class="btn btn-outline-danger">Reset</a>
                </div>
            </form>
        </div>

        <!-- BAGIAN 3: TABEL DATA UTAMA DENGAN FILTER TAMPILAN BARU -->
        <div class="table-container mb-5">
            <div class="row mb-3 align-items-center">
                <div class="col">
                    <a href="tambah_jemaat.php" class="btn btn-primary fw-medium">+ Tambah Jemaat</a>
                    <a href="cetak_laporan.php<?= isset($_GET['cari']) ? '?cari='.urlencode($_GET['cari']) : ''; ?>" target="_blank" class="btn btn-outline-secondary fw-medium">🖨️ Cetak Laporan</a>
                </div>
                <div class="col text-end">
                    <span class="badge bg-secondary py-2 px-3 rounded-pill fs-6">Hasil Filter: <?= count($jemaat_list); ?> Jemaat</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th>Usia</th>
                            <th>Kategori</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($jemaat_list) == 0): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Data jemaat tidak ditemukan atau belum ada data.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($jemaat_list as $row): ?>
                            <tr>
                                <td class="fw-bold text-primary">JM-<?= sprintf("%03d", $row['id_jemaat']); ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?= $row['jenis_kelamin'] == 'Laki-laki' ? 'L' : 'P'; ?></td>
                                <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . date('d-m-Y', strtotime($row['tanggal_lahir'])); ?></td>
                                
                                <!-- Hasil Hitung Usia Otomatis -->
                                <td class="fw-bold"><?= $row['usia']; ?> Thn</td>
                                <td>
                                    <?php if($row['kategori'] == 'Sekolah Minggu'): ?>
                                        <span class="badge bg-info text-dark">Sekolah Minggu</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Dewasa</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="small"><?= htmlspecialchars($row['no_hp']); ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status_keanggotaan'] == 'Aktif' ? 'success' : ($row['status_keanggotaan'] == 'Probation' ? 'warning' : 'secondary'); ?>">
                                        <?= htmlspecialchars($row['status_keanggotaan']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="edit_jemaat.php?id=<?= $row['id_jemaat']; ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                                        <a href="hapus_jemaat.php?id=<?= $row['id_jemaat']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jemaat ini?');">Hapus</a>
                                    </div>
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