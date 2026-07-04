<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - GPdI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #243757; color: #ffffff; padding-top: 100px; }
        .faq-box { background-color: #1b2a43; border-radius: 12px; border-left: 4px solid #46b3e6; }
        .wrapper-content { min-height: 75vh; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-5 wrapper-content">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-warning">Pertanyaan Umum (FAQ)</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="faq-box p-4 mb-4 shadow-sm">
                    <h5 class="fw-bold text-info">❓ Siapa yang dapat mengakses dashboard data jemaat?</h5>
                    <p class="text-light opacity-75 mb-0 mt-2">Hanya Sekretaris Gereja dan Gembala Sidang yang memiliki kredensial akun login resmi demi menjaga keamanan dan privasi data jemaat.</p>
                </div>
                
                <div class="faq-box p-4 mb-4 shadow-sm">
                    <h5 class="fw-bold text-info">❓ Bagaimana jika ada perubahan status atau alamat jemaat?</h5>
                    <p class="text-light opacity-75 mb-0 mt-2">Admin pelayanan (sekretariat) dapat memperbarui informasi data jemaat tersebut kapan saja secara instan melalui fitur 'Edit Data' pada dashboard.</p>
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