<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<?php
$id_kelas = $_GET['id'];
$tanggal = $_GET['tgl'];

// nama kelas
$kelas = mysqli_query($conn, "
SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'
");
$k = mysqli_fetch_array($kelas);

// data kehadiran
$data = mysqli_query($conn, "
SELECT siswa.nama_siswa, kehadiran.status
FROM siswa
LEFT JOIN kehadiran 
ON siswa.id_siswa = kehadiran.id_siswa 
AND kehadiran.tanggal='$tanggal'
WHERE siswa.id_kelas='$id_kelas'
");
?>

<div class="container">
<div class="card">

<h2>
Rekap <?= $k['nama_kelas'] ?> <br>
Tanggal: <?= $tanggal ?>
</h2>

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
<a class="btn" href="rekap_tanggal.php?id=<?= $id_kelas ?>">Kembali</a>

</div>
</div>