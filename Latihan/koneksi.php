<?php
$host = "localhost";
$user = "root";     // Sesuaikan jika user database Anda berbeda
$pass = "";         // Sesuaikan jika password database Anda berbeda
$db   = "db_sesi_user";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit();
}
