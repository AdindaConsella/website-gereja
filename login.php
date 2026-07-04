<?php
session_start();
include 'koneksi.php';

// Jika admin sudah login sebelumnya, langsung dialihkan ke dashboard tanpa harus login lagi
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Cari user berdasarkan username di database
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Mencocokkan password (silakan ganti password_verify jika Anda menggunakan md5/bcrypt)
        if ($password === $row['password']) {
            // Set session login untuk mengunci keamanan halaman dashboard
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            
            // Notifikasi sukses dan langsung dialihkan ke pendataan jemaat
            echo "<script>
                    alert('Login Berhasil! Selamat Datang " . $row['nama_lengkap'] . "'); 
                    window.location.href='dashboard.php';
                  </script>";
            exit;
        } else {
            $error = true; // Password salah
        }
    } else {
        $error = true; // Username tidak ditemukan
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem - GPDI Jehova Shammah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            background: #243757; /* Disamakan dengan warna biru gelap landing page */
            font-family: 'Poppins', sans-serif;
        }
        .card-login { max-width: 420px; margin-top: 80px; }
        .btn-primary { background-color: #46b3e6; border: none; }
        .btn-primary:hover { background-color: #3498db; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 card-login">
            <div class="text-center mb-4 text-white">
                <img src="assets/logo.png" alt="Logo" height="90" class="mb-3" onerror="this.style.display='none'">
                <h4 class="fw-bold">SISTEM INFORMASI DATA JEMAAT</h4>
                <p class="text-light-50">GPDI JEHOVA SHAMMAH</p>
            </div>
            
            <div class="card shadow border-0 p-3" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title mb-4 fw-bold text-center text-dark">Masuk Pendataan Jemaat </h5>
                    
                    <?php if (isset($error)) : ?>
                        <div class="alert alert-danger py-2 small text-center" role="alert">
                            Username atau Password salah!
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary small">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold text-white fs-5" style="border-radius: 10px;">Login</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-4 text-light small">
                &copy; <?= date('Y'); ?> GPDI Jehova Shammah - Prototype Website Skripsi
            </div>
        </div>
    </div>
</div>

</body>
</html>