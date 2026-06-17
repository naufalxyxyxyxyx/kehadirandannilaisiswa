<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>

<html>
<head>
    <title>Data Jadwal Pelajaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Data Jadwal Pelajaran</h2>
</div>

<div class="container">
<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<?php if($_SESSION['role'] == 'admin'){ ?>

<a href="tambah_jadwal.php" class="btn">
    ➕ Tambah Jadwal
</a>

<?php } ?>

<br><br>

<table border="1" width="100%">

<tr>


<th>No</th>
<th>Kelas</th>
<th>Mata Pelajaran</th>
<th>Guru</th>
<th>Hari</th>
<th>Jam</th>

<?php if($_SESSION['role'] == 'admin'){ ?>
<th>Aksi</th>
<?php } ?>


</tr>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT
j.*,
k.nama_kelas,
m.nama_mapel,
g.nama_guru

FROM jadwal_pelajaran j

JOIN kelas k
ON j.id_kelas = k.id_kelas

JOIN mata_pelajaran m
ON j.id_mapel = m.id_mapel

JOIN guru g
ON m.id_guru = g.id_guru

ORDER BY
j.hari,
j.jam_mulai
");

while($d = mysqli_fetch_assoc($query)){
?>

<tr>


<td><?= $no++; ?></td>

<td><?= $d['nama_kelas']; ?></td>

<td><?= $d['nama_mapel']; ?></td>

<td><?= $d['nama_guru']; ?></td>

<td><?= $d['hari']; ?></td>

<td>
    <?= $d['jam_mulai']; ?>
    -
    <?= $d['jam_selesai']; ?>
</td>

<?php if($_SESSION['role'] == 'admin'){ ?>

<td>

    <a
    href="edit_jadwal.php?id=<?= $d['id_jadwal']; ?>"
    class="btn"
    >
        ✏ Edit
    </a>

    <a
    href="hapus_jadwal.php?id=<?= $d['id_jadwal']; ?>"
    class="btn"
    onclick="return confirm('Yakin ingin menghapus jadwal ini?')"
    >
        🗑 Hapus
    </a>

</td>

<?php } ?>


</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>
