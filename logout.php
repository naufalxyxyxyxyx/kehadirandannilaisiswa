<?php
session_start();

// hapus semua session
session_unset();
session_destroy();

// arahkan ke halaman utama
header("location: index.php");
exit();
?>