<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<?php
$id_kelas = $_GET['id'];

// ambil nama kelas
$kelas = mysqli_query($conn, "
SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'
");
$k = mysqli_fetch_array($kelas);

// ambil tanggal kehadiran
$tanggal = mysqli_query($conn, "
SELECT DISTINCT tanggal 
FROM kehadiran
JOIN siswa ON kehadiran.id_siswa = siswa.id_siswa
WHERE siswa.id_kelas='$id_kelas'
ORDER BY tanggal DESC
");
?>

<div class="container">
<div class="card">

<h2>Rekap Tanggal - <?= $k['nama_kelas'] ?></h2>

<table>
<tr><th>Tanggal</th><th>Aksi</th></tr>

<?php while($t = mysqli_fetch_array($tanggal)){ ?>
<tr>
<td><?= $t['tanggal'] ?></td>
<td>
<a class="btn" href="rekap_detail.php?id=<?= $id_kelas ?>&tgl=<?= $t['tanggal'] ?>">
    Lihat
</a>
</td>
</tr>
<?php } ?>

</table>

<br>
<a class="btn" href="rekap.php">Kembali</a>

</div>
</div>