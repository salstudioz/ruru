<?php
session_start();
include 'koneksi.php';

// Jika sudah ada session, redirect ke index
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $data_user = mysqli_fetch_assoc($result);

        // Cek password (Tanpa hash)
        if ($password === $data_user['password']) {
            // Login Berhasil, buat Session
            $_SESSION['username'] = $data_user['username'];
            header("Location: index.php");
            exit();
        }
    }
    $error = "Username atau Password salah!";
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Halaman Login</title>
</head>

<body>
    <h2>Halaman Login User yang Terdaftar!</h2>
    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
    <form method="POST">
        <label>Username: <input type="text" name="username" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <input type="submit" name="login" value="Login">
    </form>
    <p>Buat akun baru: <a href="register.php">Registrasi</a></p>
</body>

</html>