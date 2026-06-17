<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'siswa'){
    header("Location: dashboard.php");
    exit;
}

$id_siswa = $_SESSION['id_siswa'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Presensi Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Presensi Saya</h2>
</div>

<div class="container">
<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<table>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE id_siswa='$id_siswa'
ORDER BY tanggal DESC
");

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['tanggal']; ?></td>

    <td><?= $data['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>