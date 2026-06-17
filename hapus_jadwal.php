<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "
    <script>
        alert('Akses ditolak!');
        window.location='dashboard.php';
    </script>
    ";
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM jadwal_pelajaran
WHERE id_jadwal='$id'
");

echo "
<script>
alert('Jadwal berhasil dihapus');
window.location='data_jadwal.php';
</script>
";
?>
