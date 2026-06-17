<?php
include "koneksi.php";

$id_guru = $_POST['id_guru'];

$nama_guru = $_POST['nama_guru'];
$nip = $_POST['nip'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];

mysqli_query($conn,"
UPDATE guru
SET

nama_guru='$nama_guru',
nip='$nip',
email='$email',
no_hp='$no_hp'

WHERE id_guru='$id_guru'
");

echo "
<script>
alert('Data guru berhasil diupdate');
window.location='data_guru.php';
</script>
";
?>