<?php
session_start();
// Cek apakah session 'nama' sudah ada sebelum ditampilkan
if (!isset($_SESSION['nama'])) {
    header("Location: index.php"); // Kembali ke form jika belum ada data session
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Percobaan 3</title>
</head>

<body>
    <?php echo "<h3>Hallo " . $_SESSION['nama'] . "</h3>"; ?>
    <h3>Selamat Datang Di Situs Kami</h3>
    <?php
    echo "Umur : " . $_SESSION['umur'] . " tahun<br>";
    echo "Alamat email : " . $_SESSION['email'] . "<br><br>";
    ?>
</body>

</html>