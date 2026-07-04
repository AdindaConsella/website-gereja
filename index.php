<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPdI Jehova Shammah - Sistem Informasi Data Jemaat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Efek geser layar halus saat menu diklik */
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #243757; /* Warna biru gelap mediterania */
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Styling untuk Navigasi Menu */
        .navbar {
            padding: 15px 0;
            background-color: rgba(36, 55, 87, 0.95); /* Sedikit transparan saat di-scroll */
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 20px;
            color: #ffffff !important;
        }
        .nav-link {
            color: #b0c4de !important;
            font-size: 15px;
            transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: #ffffff !important;
        }
        .btn-masuk-nav {
            border: 2px solid #46b3e6;
            color: #ffffff !important;
            border-radius: 20px;
            padding: 5px 22px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-masuk-nav:hover {
            background-color: #46b3e6;
            color: #ffffff !important;
        }

        /* Styling untuk Hero Section (Bagian Utama) */
        .hero-section {
            padding: 100px 0 80px 0;
        }
        .hero-title {
            font-size: 45px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .hero-subtitle {
            font-size: 17px;
            color: #b0c4de;
            line-height: 1.6;
            margin-bottom: 30px;
            font-weight: 300;
        }
        .hero-sub-info {
            font-size: 15px;
            margin-bottom: 25px;
        }
        .btn-get-started {
            background-color: #46b3e6;
            color: #ffffff;
            border-radius: 25px;
            padding: 12px 35px;
            font-weight: 600;
            font-size: 16px;
            border: none;
            box-shadow: 0 4px 15px rgba(70, 179, 230, 0.4);
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-get-started:hover {
            background-color: #3498db;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Ilustrasi Foto Bergerak Melayang */
        .hero-image-floating {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: melayang 4s ease-in-out infinite; 
        }

        @keyframes melayang {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="hero-section" id="home">
        <div class="container mt-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="hero-title">Pelayanan Kasih<br>Berbasis Data Jemaat</h1>
                    <p class="hero-subtitle">
                        Mewujudkan pengelolaan administrasi gereja yang tertib dan modern untuk membangun persekutuan jemaat yang lebih erat.
                    </p>
                    <p class="hero-sub-info text-warning fw-bold">Sistem Informasi Administrasi Keanggotaan Terpadu</p>
                    <a href="login.php" class="btn btn-get-started">Masuk ke Sistem</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="assets/hero-jemaat.jpg" alt="Database Jemaat GPdI" class="hero-image-floating img-fluid">
                </div>
            </div> 
        </div> 
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>