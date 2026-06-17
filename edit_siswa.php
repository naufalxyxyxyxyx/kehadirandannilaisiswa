<?php
include "koneksi.php";

$id_siswa = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM siswa
WHERE id_siswa='$id_siswa'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Edit Siswa</h2>
</div>

<div class="container">
<div class="card">

<form action="update_siswa.php" method="POST">

<input
type="hidden"
name="id_siswa"
value="<?= $data['id_siswa']; ?>"
>

<label>Nama Siswa</label>

<input
type="text"
name="nama_siswa"
value="<?= $data['nama_siswa']; ?>"
required
>

<label>NIS</label>

<input
type="text"
name="nis"
value="<?= $data['nis']; ?>"
required
>

<label>Kelas</label>

<select name="id_kelas" required>

<?php

$kelas = mysqli_query($conn,"
SELECT *
FROM kelas
");

while($k = mysqli_fetch_assoc($kelas)){
?>

<option
value="<?= $k['id_kelas']; ?>"
<?= $k['id_kelas']==$data['id_kelas'] ? 'selected' : ''; ?>
>
<?= $k['nama_kelas']; ?>
</option>

<?php } ?>

</select>

<br><br>

<button class="btn">
💾 Update
</button>

</form>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>

</body>
</html>