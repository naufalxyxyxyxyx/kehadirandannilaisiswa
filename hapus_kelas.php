<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM kelas
WHERE id_kelas='$id'
");

echo "
<script>
alert('Data kelas berhasil dihapus');
window.location='data_kelas.php';
</script>
";
?>
