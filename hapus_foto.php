<?php

session_start();
include "koneksi.php";

$username = $_SESSION['username'];

mysqli_query($conn,"
UPDATE user
SET foto=NULL
WHERE username='$username'
");

echo "
<script>
alert('Foto berhasil dihapus');
window.location='profil.php';
</script>
";
?>
