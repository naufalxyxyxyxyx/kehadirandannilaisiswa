<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<?php
$id_kelas = isset($_GET['id']) ? $_GET['id'] : null;
?>

<div class="container">
<div class="card">

<h2>Data Siswa</h2>

<?php if(!$id_kelas){ ?>

<!-- PILIH KELAS -->
<table>
<tr>
<th>Nama Kelas</th>
<th>Aksi</th>
</tr>

<?php
$kelas = mysqli_query($conn, "SELECT * FROM kelas");
while($k = mysqli_fetch_array($kelas)){
?>

<tr>
<td><?= $k['nama_kelas'] ?></td>
<td>
<a class="btn" href="data_siswa.php?id=<?= $k['id_kelas'] ?>">
    Lihat Siswa
</a>
</td>
</tr>

<?php } ?>

</table>
<a class="btn" href="dashboard.php">Kembali</a>
<?php } else { ?>

<?php
// ambil nama kelas
$kls = mysqli_query($conn, "SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'");
$kk = mysqli_fetch_array($kls);
?>

<h3>Kelas: <?= $kk['nama_kelas'] ?></h3>

<a class="btn" href="tambah_siswa.php?id=<?= $id_kelas ?>">+ Tambah</a>

<table>
<tr>
<th>Nama</th>
<th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn, "
SELECT * FROM siswa WHERE id_kelas='$id_kelas'
");

while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['nama_siswa'] ?></td>
<td>
<a class="btn" href="edit_siswa.php?id=<?= $d['id_siswa'] ?>">Edit</a>
<a class="btn" href="hapus_siswa.php?id=<?= $d['id_siswa'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
</td>
</tr>

<?php } ?>

</table>

<br>
<br>
<a class="btn" href="data_siswa.php">Kembali</a>

<?php } ?>

</div>
</div>