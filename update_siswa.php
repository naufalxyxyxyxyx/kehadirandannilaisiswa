<?php
include "koneksi.php";

$id_siswa = $_POST['id_siswa'];
$nama_siswa = $_POST['nama_siswa'];
$nis = $_POST['nis'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn,"
UPDATE siswa
SET

nama_siswa='$nama_siswa',
nis='$nis',
id_kelas='$id_kelas'

WHERE id_siswa='$id_siswa'
");

echo "
<script>
alert('Data siswa berhasil diupdate');
window.location='data_siswa.php';
</script>
";
?>