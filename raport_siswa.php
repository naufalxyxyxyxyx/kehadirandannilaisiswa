<?php
session_start();
include "koneksi.php";

if(!isset($_GET['id_siswa'])){
    header("Location: cetak_raport.php");
    exit;
}

$id_siswa = $_GET['id_siswa'];

$siswa = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT s.*, k.nama_kelas
FROM siswa s
JOIN kelas k ON s.id_kelas=k.id_kelas
WHERE s.id_siswa='$id_siswa'
"));

$kepala_sekolah = "Drs. Budi Santoso";

$rata = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT AVG(nilai) AS rata_rata
FROM nilai
WHERE id_siswa='$id_siswa'
"));

$id_kelas = $siswa['id_kelas'];

$ranking = 1;

$rank = mysqli_query($conn,"
SELECT
s.id_siswa,
AVG(n.nilai) AS rata

FROM siswa s

JOIN nilai n
ON s.id_siswa=n.id_siswa

WHERE s.id_kelas='$id_kelas'

GROUP BY s.id_siswa

ORDER BY rata DESC
");

while($r = mysqli_fetch_assoc($rank)){

    if($r['id_siswa'] == $id_siswa){
        break;
    }

    $ranking++;
}

if($rata['rata_rata'] >= 75){
    $status = "NAIK KELAS";
}else{
    $status = "TIDAK NAIK KELAS";
}

$hadir = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE id_siswa='$id_siswa'
AND status='Hadir'
"));

$izin = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE id_siswa='$id_siswa'
AND status='Izin'
"));

$sakit = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE id_siswa='$id_siswa'
AND status='Sakit'
"));

$alpha = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM kehadiran
WHERE id_siswa='$id_siswa'
AND status='Alpha'
"));

$wali = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT g.nama_guru

FROM guru g

JOIN kelas k
ON g.id_guru=k.id_guru

WHERE k.id_kelas='".$siswa['id_kelas']."'
"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Raport Siswa</title>

<link rel="stylesheet" href="style.css">

<style>

@media print{

    .no-print{
        display:none;
    }

}

table{
    border-collapse: collapse;
}

th,td{
    padding:8px;
}

</style>

</head>
<body>

<div class="navbar no-print">
    <h2>Raport Siswa</h2>
</div>

<div class="container">
<div class="card">

<div class="no-print">

<a href="cetak_raport.php" class="btn">
⬅ Kembali
</a>

<button onclick="window.print()" class="btn">
🖨 Cetak PDF
</button>

</div>

<br>

<center>

<img src="img/logo.png" width="100">

<h2>RAPORT SISWA</h2>

<h4>SMK NEGERI 1</h4>

</center>

<hr>

<table>

<tr>
<td width="150">Nama Siswa</td>
<td width="20">:</td>
<td><?= $siswa['nama_siswa']; ?></td>
</tr>

<tr>
<td>NIS</td>
<td>:</td>
<td><?= $siswa['nis']; ?></td>
</tr>

<tr>
<td>Kelas</td>
<td>:</td>
<td><?= $siswa['nama_kelas']; ?></td>
</tr>

</table>

<br>

<h3>Nilai Akhir Mata Pelajaran</h3>

<table border="1" width="100%">

<tr>

<th>No</th>
<th>Mata Pelajaran</th>
<th>Nilai Akhir</th>
<th>Predikat</th>

</tr>

<?php

$no = 1;

$nilai = mysqli_query($conn,"
SELECT
m.nama_mapel,
AVG(n.nilai) AS nilai_akhir

FROM nilai n

JOIN mata_pelajaran m
ON n.id_mapel=m.id_mapel

WHERE n.id_siswa='$id_siswa'

GROUP BY n.id_mapel
");

while($n = mysqli_fetch_assoc($nilai)){

    if($n['nilai_akhir'] >= 90){
        $predikat = "A";
    }elseif($n['nilai_akhir'] >= 80){
        $predikat = "B";
    }elseif($n['nilai_akhir'] >= 70){
        $predikat = "C";
    }else{
        $predikat = "D";
    }

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $n['nama_mapel']; ?></td>

<td><?= round($n['nilai_akhir'],2); ?></td>

<td><?= $predikat; ?></td>

</tr>

<?php } ?>

</table>

<br>

<h3>Rekap Kehadiran</h3>

<table border="1" width="100%">

<tr>

<th>Hadir</th>
<th>Izin</th>
<th>Sakit</th>
<th>Alpha</th>

</tr>

<tr>

<td><?= $hadir; ?></td>
<td><?= $izin; ?></td>
<td><?= $sakit; ?></td>
<td><?= $alpha; ?></td>

</tr>

</table>

<br>

<h3>Hasil Akhir</h3>

<table>

<tr>

<td width="180">Rata-rata Nilai</td>
<td>:</td>
<td><?= round($rata['rata_rata'],2); ?></td>

</tr>

<tr>

<td>Ranking Kelas</td>
<td>:</td>
<td><?= $ranking; ?></td>

</tr>

<tr>

<td>Status</td>
<td>:</td>
<td><b><?= $status; ?></b></td>

</tr>

</table>

<br><br><br><br>

<table width="100%">

<tr>

<td align="center">

Kepala Sekolah

<br><br><br><br>

<b><?= $kepala_sekolah; ?></b>

</td>

<td align="center">

Wali Kelas

<br><br><br><br>

<b><?= $wali['nama_guru']; ?></b>

</td>

</tr>

</table>

</div>
</div>

</body>
</html>