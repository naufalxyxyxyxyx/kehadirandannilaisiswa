<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama_kelas = $_POST['nama_kelas'];
    $id_guru = $_POST['id_guru'];

    mysqli_query($conn,"
    INSERT INTO kelas(
        nama_kelas,
        id_guru
    )
    VALUES(
        '$nama_kelas',
        '$id_guru'
    )
    ");

    echo "
    <script>
        alert('Kelas berhasil ditambahkan');
        window.location='data_kelas.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Tambah Kelas</h2>

<form method="POST">

    <label>Nama Kelas</label>
    <br><br>

    <input
        type="text"
        name="nama_kelas"
        required
        style="width:100%;padding:10px;"
    >

    <br><br>

    <label>Wali Kelas</label>
    <br><br>

    <select
        name="id_guru"
        required
        style="width:100%;padding:10px;"
    >

        <option value="">-- Pilih Wali Kelas --</option>

        <?php

        $guru = mysqli_query($conn,"
        SELECT *
        FROM guru
        WHERE id_guru NOT IN (
            SELECT id_guru
            FROM kelas
            WHERE id_guru IS NOT NULL
        )
        ORDER BY nama_guru
        ");

        while($g = mysqli_fetch_assoc($guru)){
        ?>

        <option value="<?= $g['id_guru']; ?>">
            <?= $g['nama_guru']; ?>
        </option>

        <?php } ?>

    </select>

    <br><br>

    <button
        type="submit"
        name="simpan"
        class="btn"
    >
        💾 Simpan
    </button>

    <a
        href="data_kelas.php"
        class="btn"
    >
        Batal
    </a>

</form>

</div>
</div>

</body>
</html>