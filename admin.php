<?php
// Akses /admin → file ini
// Jika sudah login sebagai admin → dashboard
// Jika sudah login tapi bukan admin → tolak
// Jika belum login → halaman login admin

session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        // Login tapi bukan admin
        header("Location: landing.php?akses=ditolak");
    }
    exit;
}

// Belum login → ke login admin
header("Location: login.php");
exit;
?>
