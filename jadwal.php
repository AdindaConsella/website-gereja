<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Ibadah - GPdI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #cfdcf3; color: #0f0e0e; padding-top: 100px; }
        .card-schedule { background-color: #060606; border: none; border-radius: 15px; transition: 0.3s; }
        .card-schedule:hover { transform: translateY(-5px); }
        .wrapper-content { min-height: 75vh; }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="container my-5 wrapper-content">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-warning">Jadwal Pelayanan Ibadah</h1>
        </div>

        <!-- Menggunakan g-4 dan col-lg-3 agar 4 kartu berjejer rapi di layar besar -->
        <div class="row g-4 justify-content-center text-white">
            
            <!-- 1. IBADAH RAYA MINGGU -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-schedule h-100 text-center p-4">
                    <div class="fs-1 mb-2">⛪</div>
                    <h5 class="fw-bold text-info mb-2">Ibadah Raya Minggu</h5>
                    <span class="badge bg-primary fs-6 mx-auto my-2" style="max-width: fit-content;">08:00 - 10:00 WIB/Minggu</span>
                    <p class="text-light opacity-75 small mt-2">Ibadah umum, persekutuan, dan pemberitaan Firman Tuhan seluruh jemaat.</p>
                </div>
            </div>

            <!-- 2. IBADAH SEKOLAH MINGGU (BARU) -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-schedule h-100 text-center p-4">
                    <div class="fs-1 mb-2"></div>
                    <h5 class="fw-bold text-warning mb-2">Sekolah Minggu (PBI)</h5>
                    <span class="badge bg-warning text-dark fs-6 mx-auto my-2" style="max-width: fit-content;">08:00 - 09:30 WIB/Minggu</span>
                    <p class="text-light opacity-75 small mt-2">Ibadah anak-anak, kelas kreativitas, dan penanaman iman sejak dini.</p>
                </div>
            </div>

            <!-- 3. IBADAH PEMUDA -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-schedule h-100 text-center p-4">
                    <div class="fs-1 mb-2">🎸</div>
                    <h5 class="fw-bold text-success mb-2">Ibadah Pemuda (Youth)</h5>
                    <span class="badge bg-success fs-6 mx-auto my-2" style="max-width: fit-content;">17:00 - 19:00 WIB/Sabtu</span>
                    <p class="text-light opacity-75 small mt-2">Wadah persekutuan, pujian penyembahan, dan pengajaran bagi generasi muda.</p>
                </div>
            </div>

            <!-- 4. IBADAH DOA TENGAH MINGGU -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-schedule h-100 text-center p-4">
                    <div class="fs-1 mb-2">🔥</div>
                    <h5 class="fw-bold text-danger mb-2">Doa Tengah Minggu</h5>
                    <span class="badge bg-danger fs-6 mx-auto my-2" style="max-width: fit-content;">19:00 - 20:30 WIB/Kamis</span>
                    <p class="text-light opacity-75 small mt-2">Ibadah doa bersama, pendalaman Alkitab, dan saling menguatkan dalam iman.</p>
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