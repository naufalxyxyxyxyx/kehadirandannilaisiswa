<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'siswa'){
    header("Location: dashboard.php");
    exit;
}

$id_siswa = $_SESSION['id_siswa'];

$rata = mysqli_query($conn,"
SELECT AVG(nilai) AS rata_rata
FROM nilai
WHERE id_siswa='$id_siswa'
");

$dataRata = mysqli_fetch_assoc($rata);

$nilai_akhir = round($dataRata['rata_rata'],2);

if($nilai_akhir >= 80){
    $predikat = "A";
}
elseif($nilai_akhir >= 75){
    $predikat = "B";
}
elseif($nilai_akhir >= 60){
    $predikat = "C";
}
elseif($nilai_akhir >= 50){
    $predikat = "D";
}
else{
    $predikat = "E";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nilai Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Nilai Saya</h2>
</div>

<div class="container">

<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<h3>
    Nama Siswa :
    <?= $_SESSION['nama_siswa']; ?>
</h3>

<h3>
    Nilai Akhir :
    <?= $nilai_akhir; ?>
</h3>

<h3>
    Predikat :
    <?= $predikat; ?>
</h3>

<br>

<table>

<tr>
    <th>No</th>
    <th>Mata Pelajaran</th>
    <th>Jenis Nilai</th>
    <th>Nama Penilaian</th>
    <th>Nilai</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT *

FROM nilai n

JOIN mata_pelajaran m
ON n.id_mapel = m.id_mapel

WHERE n.id_siswa='$id_siswa'

ORDER BY n.tanggal_input DESC
");

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['nama_mapel']; ?></td>

    <td><?= $data['jenis_nilai']; ?></td>

    <td><?= $data['nama_penilaian']; ?></td>

    <td><?= $data['nilai']; ?></td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>