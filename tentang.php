<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - GPdI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #243757; /* Warna biru gelap mediterania yang sama */
            color: #0b0a0a;
            overflow-x: hidden;
            padding-top: 100px; /* Jarak atas supaya konten tidak tertutup navbar fixed */
        }
        .card-custom {
            background-color: #13263a; /* Warna card background gelap kontras */
            border: none;
            border-radius: 15px;
            color: white;
        }
        /* Style tambahan agar footer tetap di bawah jika konten sedikit */
        .wrapper-content {
            min-height: 70vh;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-5 wrapper-content">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-warning">Tentang Pelayanan Data</h1>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-custom p-4 shadow mb-4">
                    <h4 class="fw-bold text-info mb-3">✨ Visi & Misi Sistem</h4>
                    <p class="lead" style="font-size: 16px; line-height: 1.8;">
                        Sistem Informasi Manajemen Data Jemaat ini dibangun untuk mewujudkan tata kelola administrasi gereja yang tertib, modern, dan terintegrasi. Dengan adanya sistem ini, proses pembukuan, pengelolaan, serta analisis data statistik jemaat dapat dilakukan secara digital, cepat, dan akurat demi mendukung efektivitas pelayanan penggembalaan.
                    </p>
                </div>

                <div class="card card-custom p-4 shadow">
                    <h4 class="fw-bold text-info mb-3">🔒 Keamanan & Hak Akses</h4>
                    <p style="font-size: 15px; line-height: 1.7;" class="text-light">
                        Seluruh data yang tersimpan di dalam sistem ini bersifat rahasia dan dilindungi oleh enkripsi berbasis session. Hak akses penuh pengubahan dan pengelolaan data jemaat hanya diberikan kepada internal organisasi, yaitu **Sekretaris Gereja** dan **Gembala Sidang GPdI Jehova Shammah Sanggapura**.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 text-center" style="background-color: #e6e7e8; color: white;">
        <p class="small text-muted mb-0">&copy; 2026 - Prototype Website Skripsi - All Rights Reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>