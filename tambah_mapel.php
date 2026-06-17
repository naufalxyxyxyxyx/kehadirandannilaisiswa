<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Pelajaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Tambah Mata Pelajaran</h2>
</div>

<div class="container">
<div class="card">

<form action="simpan_mapel.php" method="POST">

<label>Nama Mata Pelajaran</label>

<input
type="text"
name="nama_mapel"
required
>

<label>Guru Pengampu</label>

<select name="id_guru" required>

<option value="">
-- Pilih Guru --
</option>

<?php

$guru = mysqli_query($conn,"
SELECT *
FROM guru
ORDER BY nama_guru
");

while($g = mysqli_fetch_assoc($guru)){
?>

<option value="<?= $g['id_guru']; ?>">
    <?= $g['nama_guru']; ?>
</option>

<?php } ?>

</select>

<br><br>

<button
type="submit"
class="btn"
>
💾 Simpan
</button>

</form>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>

</body>
</html>