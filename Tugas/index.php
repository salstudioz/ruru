<?php
session_start();

$timeout = 10; // Durasi timeout 10 detik

// 1. Cek Session Login
if (!isset($_SESSION['tugas_username'])) {
    header("Location: login.php");
    exit();
}

// 2. Logika Auto Logout (Timeout)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    // Timeout tercapai
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=true");
    exit();
}

// 3. Update waktu aktivitas terakhir (Ini me-reset timer)
$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tugas Index (10 Detik Timeout)</title>
</head>

<body>
    <h2>Halo Althaaf, Selamat Datang Di Halaman Latihan Belajar Session dan User Authentication!</h2>
    <h3>Selamat datang, <?php echo htmlspecialchars($_SESSION['tugas_username']); ?>!</h3>
    <p>Halaman ini akan otomatis *logout* jika Anda diam selama **10 detik**.</p>
    <p>Coba refresh halaman ini dalam waktu 10 detik untuk me-reset timer.</p>
    <p><a href="logout.php">Logout Manual</a></p>
</body>

</html>