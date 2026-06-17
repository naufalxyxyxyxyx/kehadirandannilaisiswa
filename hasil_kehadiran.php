<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<?php
$id_kelas = $_GET['id'];
$tanggal = date('Y-m-d');

// ambil nama kelas
$kelas = mysqli_query($conn, "
SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'
");
$k = mysqli_fetch_array($kelas);

// ambil data siswa + kehadiran
$data = mysqli_query($conn, "
SELECT siswa.nama_siswa, kehadiran.status 
FROM siswa
LEFT JOIN kehadiran 
ON siswa.id_siswa = kehadiran.id_siswa 
AND kehadiran.tanggal = '$tanggal'
WHERE siswa.id_kelas = '$id_kelas'
");
?>

<div class="container">
<div class="card">

<h2>Hasil kehadiran Kelas <?= $k['nama_kelas'] ?> - <?= date('d-m-Y') ?></h2>

<table>
<tr>
<th>Nama</th>
<th>Status</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>
<tr>
<td><?= $d['nama_siswa'] ?></td>
<td><?= $d['status'] ?? '-' ?></td>
</tr>
<?php } ?>

</table>

<br>

<a class="btn" href="kehadiran_kelas.php?id=<?= $id_kelas ?>">Edit Lagi</a>
<br>
<a class="btn" href="data_kelas.php">Kembali</a>

</div>
</div>