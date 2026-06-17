<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Pelajaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Data Mata Pelajaran</h2>
</div>

<div class="container">
<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<a href="tambah_mapel.php" class="btn">
    ➕ Tambah Mapel
</a>

<br><br>

<table border="1" width="100%">

<tr>
    <th>No</th>
    <th>Mata Pelajaran</th>
    <th>Guru Pengampu</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT m.*, g.nama_guru

FROM mata_pelajaran m

LEFT JOIN guru g
ON m.id_guru = g.id_guru

ORDER BY m.nama_mapel
");

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['nama_mapel']; ?></td>

    <td><?= $data['nama_guru']; ?></td>

    <td>
<td>

    <a
    href="edit_mapel.php?id=<?= $data['id_mapel']; ?>"
    class="btn"
    >
        ✏ Edit
    </a>
        <a
        href="hapus_mapel.php?id=<?= $data['id_mapel']; ?>"
        class="btn"
        onclick="return confirm('Yakin hapus mata pelajaran ini?')"
        >
            🗑 Hapus
        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>