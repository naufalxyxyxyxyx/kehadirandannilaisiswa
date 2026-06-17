<?php
include "koneksi.php";

$id_guru = $_GET['id'];

$guru = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM guru
WHERE id_guru='$id_guru'
"));

$id_user = $guru['id_user'];

mysqli_query($conn,"
DELETE FROM guru
WHERE id_guru='$id_guru'
");

mysqli_query($conn,"
DELETE FROM user
WHERE id_user='$id_user'
");

echo "
<script>
alert('Data guru berhasil dihapus');
window.location='data_guru.php';
</script>
";
?>