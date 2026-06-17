<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Tambah Siswa</h2>
</div>

<div class="container">
<div class="card">

<a href="data_siswa.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<form action="simpan_tambah_siswa.php" method="POST">

    <label>Nama Siswa</label>
    <input
        type="text"
        name="nama_siswa"
        required
    >

    <label>NIS</label>
    <input
        type="text"
        name="nis"
        required
    >

    <label>Kelas</label>

    <select name="id_kelas" required>

        <option value="">
            -- Pilih Kelas --
        </option>

        <?php

        $kelas = mysqli_query($conn,"
        SELECT *
        FROM kelas
        ORDER BY nama_kelas
        ");

        while($k = mysqli_fetch_assoc($kelas)){
        ?>

        <option value="<?= $k['id_kelas']; ?>">
            <?= $k['nama_kelas']; ?>
        </option>

        <?php } ?>

    </select>

    <button
        type="submit"
        name="simpan"
        class="btn"
    >
        💾 Simpan Siswa
    </button>

</form>
<a class="btn" href="dashboard.php">Kembali</a>
</div>
</div>

</body>
</html>