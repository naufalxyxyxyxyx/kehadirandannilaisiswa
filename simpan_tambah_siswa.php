<?php
include "koneksi.php";

$nama_siswa = $_POST['nama_siswa'];
$nis = $_POST['nis'];
$id_kelas = $_POST['id_kelas'];

mysqli_query($conn,"
INSERT INTO siswa(
    nama_siswa,
    nis,
    id_kelas
)
VALUES(
    '$nama_siswa',
    '$nis',
    '$id_kelas'
)
");

echo "
<script>
alert('Siswa berhasil ditambahkan');
window.location='data_siswa.php';
</script>
";
?>