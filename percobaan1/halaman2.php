<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Percobaan 1</title>
</head>

<body>
    <h1>Hasil Kiriman Session pada Halaman 2</h1>
    <?php
    echo "<h2>Username session di Halaman 2:</h2>";
    // Cek apakah session 'username' sudah diset sebelum menampilkannya
    if (isset($_SESSION['username'])) {
        echo $_SESSION['username'];
    } else {
        echo "Session 'username' belum diset atau sudah kadaluarsa.";
    }
    echo "<br><br>";
    ?>
    <a href="halaman1.php">Ke Halaman 1</a>
</body>

</html>