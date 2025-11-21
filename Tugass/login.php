<?php
session_start();

$valid_users_default = [
    'default@mail.com' => 'default123',
];

$valid_users = $valid_users_default;

if (isset($_SESSION['temp_username']) && isset($_SESSION['temp_password'])) {
    $valid_users[$_SESSION['temp_username']] = $_SESSION['temp_password'];
}

$message = '';
$current_username_display = $_SESSION['temp_username'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_username']) && !empty($_POST['new_username'])) {
        $new_username = htmlspecialchars($_POST['new_username']);
        $_SESSION['temp_username'] = $new_username;
        $current_username_display = $new_username;
        $message .= "Username $new_username berhasil ditambahkan!\\n";
    }

    if (isset($_POST['add_password']) && isset($_POST['new_password'])) {
        if (!isset($_SESSION['temp_username'])) {
            $message = "ERROR: Silakan Tambahkan Username terlebih dahulu!";
        } else {
            $new_password = $_POST['new_password'];
            $_SESSION['temp_password'] = $new_password;
            $valid_users[$_SESSION['temp_username']] = $new_password;
            $message = "Password untuk user {$_SESSION['temp_username']} berhasil ditambahkan!";
        }
    }

    if (isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (isset($valid_users[$username]) && $valid_users[$username] === $password) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['last_activity'] = time();
            header("Location: index.php");
            exit;
        } else {
            $message = "Username atau Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Halaman Login</title>
</head>

<body>
    <?php
    if (!empty($message) && !isset($_POST['add_username'])) {
        echo "<p>$message</p>";
    }
    ?>

    <h1>Tambahkan Username!</h1>
    <form action="login.php" method="post">
        <input type="text" name="new_username" placeholder="Username" value="<?php echo htmlspecialchars($current_username_display); ?>">
        <input type="submit" name="add_username" value="Tambah Username">
    </form>

    <?php if (isset($current_username_display) && isset($_POST['add_username'])): ?>
        <p>Username <?php echo htmlspecialchars($current_username_display); ?> berhasil ditambahkan!</p>
    <?php endif; ?>

    <h1>Tambahkan Password!</h1>
    <form action="login.php" method="post">
        <input type="password" name="new_password" placeholder="Password">
        <input type="submit" name="add_password" value="Tambah Password">
    </form>

    <h1>Silakan Login!</h1>
    <form action="login.php" method="post">
        Username: <input type="text" name="username" value="<?php echo htmlspecialchars($current_username_display); ?>"><br><br>
        Password: <input type="password" name="password"><br><br>
        <input type="submit" name="login" value="Login">
    </form>

</body>

</html>