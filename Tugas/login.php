<?php
session_start();

$user_data = [
    'taftaganteng' => 'taftaganteng', // 
    'user2' => 'pass2'
];

if (isset($_POST['login'])) {
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];

    // Cek di array
    if (isset($user_data[$username_input]) && $user_data[$username_input] === $password_input) {
        // Login Berhasil
        $_SESSION['tugas_username'] = $username_input;
        $_SESSION['last_activity'] = time(); // Set waktu aktivitas awal
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau Password salah.";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tugas Login Array</title>
</head>

<body>
    <h2>Halaman Login (Tugas 1 - Array)</h2>
    <p>Password Anda adalah: **taftaganteng**</p>
    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
    <form method="POST">
        <label>Username: <input type="text" name="username" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>

</html>