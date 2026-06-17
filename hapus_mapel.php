<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");

echo "
<script>
alert('Data mata pelajaran berhasil dihapus');
window.location='data_mapel.php';
</script>
";
?>