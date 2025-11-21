<?php
session_start();
// Hapus semua variabel session
session_unset();
// Hancurkan session
session_destroy();
header("Location: index.php");
exit;
