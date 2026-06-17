<?php
include "koneksi.php";

$nama_mapel = $_POST['nama_mapel'];
$id_guru = $_POST['id_guru'];

mysqli_query($conn,"
INSERT INTO mata_pelajaran(
    nama_mapel,
    id_guru
)
VALUES(
    '$nama_mapel',
    '$id_guru'
)
");

echo "
<script>
alert('Mata pelajaran berhasil ditambahkan');
window.location='data_mapel.php';
</script>
";
?>