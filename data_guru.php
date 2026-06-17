<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Data Guru</h2>
</div>

<div class="container">
<div class="card">

<div class="aksi">

    <a href="dashboard.php" class="btn">
        ⬅ Kembali
    </a>

    <a href="tambah_guru.php" class="btn">
        ➕ Tambah Guru
    </a>

</div>

<br>

<table>

<tr>
    <th>No</th>
    <th>Nama Guru</th>
    <th>NIP</th>
    <th>Email</th>
    <th>No HP</th>
    <th>Username</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

$query = mysqli_query($conn,"
SELECT *
FROM guru g
JOIN user u
ON g.id_user = u.id_user
ORDER BY g.nama_guru ASC
");

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['nama_guru']; ?></td>

    <td><?= $data['nip']; ?></td>

    <td><?= $data['email']; ?></td>

    <td><?= $data['no_hp']; ?></td>

    <td><?= $data['username']; ?></td>

    <td>

        <a
        href="edit_guru.php?id=<?= $data['id_guru']; ?>"
        class="btn"> Edit
        </a>

        <a
        href="hapus_guru.php?id=<?= $data['id_guru']; ?>"
        class="btn"
        onclick="return confirm('Yakin hapus data guru?')">
        Hapus
        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>