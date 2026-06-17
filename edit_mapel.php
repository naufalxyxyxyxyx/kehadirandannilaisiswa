<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM mata_pelajaran
WHERE id_mapel='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['simpan'])){

    $nama_mapel = $_POST['nama_mapel'];
    $id_guru = $_POST['id_guru'];

    mysqli_query($conn,"
    UPDATE mata_pelajaran
    SET
        nama_mapel='$nama_mapel',
        id_guru='$id_guru'
    WHERE id_mapel='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diubah');
        window.location='data_mapel.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mata Pelajaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Edit Mata Pelajaran</h2>

<form method="POST">

    <label>Nama Mata Pelajaran</label>
    <input
        type="text"
        name="nama_mapel"
        value="<?= $data['nama_mapel']; ?>"
        required
    >

    <br><br>

    <label>Guru Pengampu</label>

    <select name="id_guru" required>

        <?php

        $guru = mysqli_query($conn,"
        SELECT * FROM guru
        ORDER BY nama_guru
        ");

        while($g = mysqli_fetch_assoc($guru)){

            $selected = '';

            if($g['id_guru'] == $data['id_guru']){
                $selected = 'selected';
            }

            echo "
            <option value='$g[id_guru]' $selected>
                $g[nama_guru]
            </option>
            ";
        }

        ?>

    </select>

    <br><br>

    <button type="submit" name="simpan" class="btn">
        💾 Simpan
    </button>

    <a href="data_mapel.php" class="btn">
        Batal
    </a>

</form>

</div>
</div>

</body>
</html>