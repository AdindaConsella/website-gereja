<?php
session_start();
// Pastikan user sudah login sebelum mencetak
if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit; 
}
include 'koneksi.php';

// Ambil kata kunci pencarian jika admin ingin mencetak data yang disaring saja
$kata_kunci = "";
if (isset($_GET['cari'])) {
    $kata_kunci = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $query = "SELECT * FROM jemaat WHERE nama_lengkap LIKE '%$kata_kunci%' ORDER BY id_jemaat DESC";
} else {
    $query = "SELECT * FROM jemaat ORDER BY id_jemaat DESC";
}

$result = mysqli_query($koneksi, $query);

// KODE BARU: Menghitung total jemaat yang ada di dalam database hasil query
$total_jemaat = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Data Jemaat - GPDI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; font-family: 'Times New Roman', Times, serif; }
        .kop-surat { border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .info-total { font-size: 16px; font-weight: bold; margin-bottom: 15px; }
        @media print {
            .no-print { display: none; } /* Menyembunyikan tombol cetak saat kertas diprint */
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="no-print mb-3">
        <button onclick="window.print();" class="btn btn-success">🖨️ Cetak Sekarang (Print/PDF)</button>
        <a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="text-center kop-surat">
        <h3 class="fw-bold mb-0">GPDI JEHOVA SHAMMAH</h3>
        <p class="mb-1">SISTEM INFORMASI DATA JEMAAT (PROTOTYPE SKRIPSI)</p>
        <small class="text-muted">Laporan Akhir Data Keanggotaan Jemaat Terkini</small>
    </div>

    <h4 class="text-center fw-bold mb-4">LAPORAN DATA JEMAAT</h4>

    <div class="info-total d-flex justify-content-between">
        <span>Kriteria: <?= isset($_GET['cari']) ? "Pencarian '" . htmlspecialchars($_GET['cari']) . "'" : "Semua Jemaat"; ?></span>
        <span>TOTAL JEMAAT: <span class="badge bg-dark text-white p-2" style="font-size: 14px;"><?= $total_jemaat; ?> Orang</span></span>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>L/P</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if ($total_jemaat > 0) {
                while ($row = mysqli_fetch_assoc($result)) : 
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $row['nama_lengkap']; ?></td>
                <td class="text-center"><?= $row['jenis_kelamin']; ?></td>
                <td><?= $row['tempat_lahir'] . ', ' . date('d-m-Y', strtotime($row['tanggal_lahir'])); ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['status_keanggotaan']; ?></td>
            </tr>
            <?php 
                endwhile; 
            } else {
                echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data jemaat yang tersimpan atau tidak ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="row mt-5">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Sanggapura, <?= date('d F Y'); ?></p>
            <p class="mb-5">Mengetahui,<br><b>Pengurus Gereja</b></p>
            <br><br>
            <p class="text-decoration-underline fw-bold">( _______________________ )</p>
        </div>
    </div>
</div>

</body>
</html>