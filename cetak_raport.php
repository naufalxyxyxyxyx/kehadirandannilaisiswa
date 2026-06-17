<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'guru'){
    header("Location: dashboard.php");
    exit;
}

$id_guru = $_SESSION['id_guru'];

$query = mysqli_query($conn,"
SELECT
s.*,
k.nama_kelas

FROM siswa s

JOIN kelas k
ON s.id_kelas = k.id_kelas

WHERE k.id_guru='$id_guru'

ORDER BY s.nama_siswa ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Raport</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Cetak Raport Siswa</h2>
</div>

<div class="container">
<div class="card">

<div class="aksi">

    <a href="dashboard.php" class="btn">
        ⬅ Kembali
    </a>

</div>

<br>

<table>

<tr>

    <th>No</th>
    <th>Nama Siswa</th>
    <th>NIS</th>
    <th>Kelas</th>
    <th>Aksi</th>

</tr>

<?php

$no = 1;

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['nama_siswa']; ?></td>

    <td><?= $data['nis']; ?></td>

    <td><?= $data['nama_kelas']; ?></td>

    <td>

        <a
        href="raport_siswa.php?id_siswa=<?= $data['id_siswa']; ?>"
        class="btn"
        >
            📄 Lihat Raport
        </a>

    </td>

</tr>

<?php } ?>

</table>

<?php

mysqli_data_seek($query, 0);

if(mysqli_num_rows($query) == 0){
?>

<br>

<p align="center">

    Anda belum menjadi wali kelas atau belum ada siswa pada kelas yang diampu.

</p>

<?php } ?>

</div>
</div>

</body>
</html>