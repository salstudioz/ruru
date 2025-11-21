<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Percobaan 2</title>
</head>

<body>
    <?php
    echo "Username session: ";
    // Tampilkan nilai session 'username' jika sudah diset
    if (isset($_SESSION['username'])) {
        echo $_SESSION['username'];
    } else {
        echo "Belum diset";
    }
    echo "<br><br>";
    ?>
    <a href="set.php"><button>Set Session</button></a>
    <a href="destroy.php"><button>Destroy Session</button></a>
</body>

</html>