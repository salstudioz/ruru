<?php
session_start();

// Cek Session: Jika tidak ada session, redirect ke login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Halaman Index</title>
</head>

<body>
    <h2>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Selamat datang di Halaman Index. Ini adalah halaman utama setelah login berhasil.</p>
    <p><a href="logout.php">Logout</a></p>
</body>

</html>