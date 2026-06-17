<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<div class="card">

<h2>Pilih Kelas</h2>

<table>
<tr><th>Kelas</th><th>Aksi</th></tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM kelas");
while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['nama_kelas'] ?></td>
<td>
<a class="btn" href="rekap_tanggal.php?id=<?= $d['id_kelas'] ?>">
    Lihat Tanggal
</a>
</td>
</tr>

<?php } ?>

</table>
<br>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>