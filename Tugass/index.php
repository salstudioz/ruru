<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Atur batasan waktu idle (10 detik)
$idle_timeout = 10;

// Cek waktu idle
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $idle_timeout)) {
    // Jika waktu idle melebihi batas, lakukan logout
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}

// Update waktu aktivitas terakhir
$_SESSION['last_activity'] = time();

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Halaman Index</title>
</head>

<body>
    <h1>Halaman Index</h1>
    <p>Selamat datang <?php echo htmlspecialchars($username); ?>, Anda berhasil login!</p>

    <p>Sistem akan otomatis logout dalam <span id="countdown">10</span> detik.</p>


    <script>
        // Script untuk visual timer
        let timer = 10;
        const countdownElement = document.getElementById('countdown');

        function updateCountdown() {
            timer--;
            countdownElement.textContent = timer;
            if (timer <= 0) {
                // Setelah 10 detik, browser akan diarahkan ke halaman logout
                window.location.href = 'logout.php?auto=1';
            } else {
                setTimeout(updateCountdown, 1000); // Panggil lagi setelah 1 detik
            }
        }

        // Mulai timer
        setTimeout(updateCountdown, 1000);
    </script>
</body>

</html>