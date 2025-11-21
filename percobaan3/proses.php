<?php
session_start();

// Ambil data dari form
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$email = $_POST['email'];

// Simpan data ke dalam session
$_SESSION['nama'] = $nama;
$_SESSION['umur'] = $umur;
$_SESSION['email'] = $email;

// Redirect ke halaman home.php
header("Location: home.php");
exit;
