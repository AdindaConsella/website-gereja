<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Pelayanan - GPdI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #243757; color: #ffffff; padding-top: 100px; }
        .card-feature { background-color: #1b2a43; border: none; border-radius: 15px; transition: 0.3s; }
        .card-feature:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .wrapper-content { min-height: 75vh; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-5 wrapper-content">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-warning">Fitur Pelayanan Sistem</h1>
        </div>

        <div class="row g-4 text-white">
            <div class="col-md-4">
                <div class="card card-feature h-100 p-4">
                    <div class="card-body">
                        <div class="fs-1 mb-3">📂</div>
                        <h4 class="card-title fw-bold text-info">Pencarian Cepat</h4>
                        <p class="card-text text-light opacity-75">Fitur pencarian data jemaat yang dirancang terintegrasi. Memungkinkan admin menemukan informasi identitas keanggotaan jemaat secara akurat hanya dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature h-100 p-4">
                    <div class="card-body">
                        <div class="fs-1 mb-3">🖨️</div>
                        <h4 class="card-title fw-bold text-success">Cetak Laporan</h4>
                        <p class="card-text text-light opacity-75">Sistem secara otomatis mengolah data jemaat menjadi laporan statistik yang siap dicetak. Sangat membantu kebutuhan arsip berkala fisik di dokumen sekretariat.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature h-100 p-4">
                    <div class="card-body">
                        <div class="fs-1 mb-3">🔒</div>
                        <h4 class="card-title fw-bold text-warning">Keamanan Data</h4>
                        <p class="card-text text-light opacity-75">Keamanan adalah prioritas. Seluruh halaman dashboard admin dilindungi enkripsi session berlapis, mencegah kebocoran data jemaat dari pihak luar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 text-center" style="background-color: #1b2a43; color: white;">
        <p class="small text-muted mb-0">&copy; 2026 - Prototype Website Skripsi - All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>