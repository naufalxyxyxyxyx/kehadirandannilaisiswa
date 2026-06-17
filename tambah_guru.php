<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Tambah Guru</h2>
</div>

<div class="container">
<div class="card">

<a href="data_guru.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<form action="simpan_tambah_guru.php" method="POST">

    <label>Nama Guru</label>
    <input
        type="text"
        name="nama_guru"
        required
    >

    <label>NIP</label>
    <input
        type="text"
        name="nip"
        required
    >

    <label>Email</label>
    <input
        type="email"
        name="email"
        required
    >

    <label>No HP</label>
    <input
        type="text"
        name="no_hp"
        required
    >

    <label>Username</label>
    <input
        type="text"
        name="username"
        required
    >

    <label>Password</label>
    <input
        type="password"
        name="password"
        required
    >

    <button
        type="submit"
        name="simpan"
        class="btn"
    >
        💾 Simpan Guru
    </button>

</form>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>

</body>
</html>