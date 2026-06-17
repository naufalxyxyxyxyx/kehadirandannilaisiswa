<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Data Kelas</h2>

<a class="btn" href="tambah_kelas.php">
    ➕ Tambah Kelas
</a>

<br><br>

<table border="1" width="100%">

<tr>
    <th>No</th>
    <th>Nama Kelas</th>
    <th>Wali Kelas</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,"
SELECT k.*, g.nama_guru
FROM kelas k
LEFT JOIN guru g
ON k.id_guru = g.id_guru
ORDER BY k.nama_kelas
");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $d['nama_kelas']; ?></td>

    <td><?= $d['nama_guru']; ?></td>

    <td>

        <a class="btn"
        href="kehadiran_kelas.php?id=<?= $d['id_kelas']; ?>">
            Kehadiran
        </a>

        <a class="btn"
        href="edit_kelas.php?id=<?= $d['id_kelas']; ?>">
            ✏ Edit
        </a>

        <a class="btn"
        href="hapus_kelas.php?id=<?= $d['id_kelas']; ?>"
        onclick="return confirm('Yakin ingin menghapus kelas ini?')">
            🗑 Hapus
        </a>

    </td>

</tr>

<?php } ?>

</table>

<br>

<a class="btn" href="dashboard.php">
    ⬅ Kembali
</a>

</div>
</div>

</body>
</html>