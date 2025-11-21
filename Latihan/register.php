<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // Validasi sederhana
    if ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Ambil password dari form dan simpan (TIDAK DI-HASH untuk kesederhanaan praktikum)
        // Jika ingin aman, gunakan: $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO user (username, password) VALUES ('$username', '$password')";

        if (mysqli_query($koneksi, $query)) {
            $success = "Registrasi berhasil! Silakan <a href='login.php'>Login</a>.";
        } else {
            $error = "Registrasi gagal atau Username sudah terdaftar.";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Halaman Register</title>
</head>

<body>
    <h2>Halaman Registrasi Akun Mahasiswa</h2>
    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p style='color: green;'>$success</p>"; ?>
    <form method="POST">
        <label>Username: <input type="text" name="username" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <label>Konfirmasi Password: <input type="password" name="konfirmasi_password" required></label><br><br>
        <input type="submit" name="register" value="Register">
    </form>
    <p>Sudah memiliki akun? <a href="login.php">Login</a></p>
</body>

</html>