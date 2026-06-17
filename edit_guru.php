<?php
include "koneksi.php";

$id_guru = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM guru
WHERE id_guru='$id_guru'
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Guru</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
<h2>Edit Guru</h2>
</div>

<div class="container">
<div class="card">

<form action="update_guru.php" method="POST">

<input
type="hidden"
name="id_guru"
value="<?= $data['id_guru']; ?>"
>

<label>Nama Guru</label>

<input
type="text"
name="nama_guru"
value="<?= $data['nama_guru']; ?>"
required
>

<label>NIP</label>

<input
type="text"
name="nip"
value="<?= $data['nip']; ?>"
required
>

<label>Email</label>

<input
type="email"
name="email"
value="<?= $data['email']; ?>"
required
>

<label>No HP</label>

<input
type="text"
name="no_hp"
value="<?= $data['no_hp']; ?>"
required
>

<button class="btn">
💾 Update
</button>

</form>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>

</body>
</html>