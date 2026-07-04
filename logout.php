<?php
session_start();

// Hapus semua data session login
$_SESSION = [];
session_unset();
session_destroy();

// Alihkan halaman ke login.php dengan pesan sukses keluar
echo "<script>
        alert('Anda telah berhasil keluar dari sistem.');
        window.location.href = 'login.php';
      </script>";
exit;
?>