<?php
// Mendeteksi nama file yang sedang aktif saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/logo.png" alt="Logo GPdI" height="50" class="d-inline-block align-top me-2">
            <span>GPdI Jehova Shammah</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'tentang.php') ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'fitur.php') ? 'active' : ''; ?>" href="fitur.php">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'jadwal.php') ? 'active' : ''; ?>" href="jadwal.php">Jadwal Ibadah</a>
                </li> 
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'faq.php') ? 'active' : ''; ?>" href="faq.php">FAQ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>