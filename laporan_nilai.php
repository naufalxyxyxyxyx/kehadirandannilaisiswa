<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Nilai Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Laporan Nilai Siswa</h2>
</div>

<div class="container">
<div class="card">

<div class="aksi">

    <a href="dashboard.php" class="btn">
        ⬅ Kembali
    </a>

    <?php if($_SESSION['role'] == 'guru'){ ?>

    <a href="input_nilai.php" class="btn">
        ➕ Input Nilai
    </a>

    <?php } ?>

</div>

<br>

<!-- PILIH KELAS -->

<form method="GET">

    <label>Pilih Kelas</label>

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

        <option
            value="<?= $k['id_kelas']; ?>"
            <?= (isset($_GET['id_kelas']) && $_GET['id_kelas']==$k['id_kelas']) ? 'selected' : ''; ?>
        >
            <?= $k['nama_kelas']; ?>
        </option>

        <?php } ?>

    </select>

    <button
        type="submit"
        class="btn"
    >
        Pilih Kelas
    </button>

</form>

<br>

<?php
if(isset($_GET['id_kelas'])){

$id_kelas = $_GET['id_kelas'];
?>

<!-- PILIH SISWA -->

<form method="GET">

    <input
        type="hidden"
        name="id_kelas"
        value="<?= $id_kelas; ?>"
    >

    <label>Pilih Siswa</label>

    <select name="id_siswa" required>

        <option value="">
            -- Pilih Siswa --
        </option>

        <?php

        $siswa = mysqli_query($conn,"
        SELECT *
        FROM siswa
        WHERE id_kelas='$id_kelas'
        ORDER BY nama_siswa
        ");

        while($s = mysqli_fetch_assoc($siswa)){
        ?>

        <option
            value="<?= $s['id_siswa']; ?>"
            <?= (isset($_GET['id_siswa']) && $_GET['id_siswa']==$s['id_siswa']) ? 'selected' : ''; ?>
        >
            <?= $s['nama_siswa']; ?>
        </option>

        <?php } ?>

    </select>

    <button
        type="submit"
        class="btn"
    >
        Lihat Nilai
    </button>

</form>

<?php } ?>

<br>

<?php

if(isset($_GET['id_siswa'])){

$id_siswa = $_GET['id_siswa'];

$data_siswa = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT s.*, k.nama_kelas

FROM siswa s

JOIN kelas k
ON s.id_kelas = k.id_kelas

WHERE s.id_siswa='$id_siswa'
")
);

?>

<h3>
    <?= $data_siswa['nama_siswa']; ?>
</h3>

<p align="center">
    Kelas :
    <b><?= $data_siswa['nama_kelas']; ?></b>
</p>

<table>

<tr>
    <th>No</th>
    <th>Mata Pelajaran</th>
    <th>Jenis Nilai</th>
    <th>Nama Penilaian</th>
    <th>Nilai</th>
    <th>Tanggal</th>
</tr>

<?php

$no = 1;

if($_SESSION['role'] == 'guru'){

    $id_guru = $_SESSION['id_guru'];

    $query = mysqli_query($conn,"
    SELECT *

    FROM nilai n

    JOIN mata_pelajaran m
    ON n.id_mapel = m.id_mapel

    WHERE
    n.id_siswa='$id_siswa'
    AND n.id_guru='$id_guru'

    ORDER BY
    n.tanggal_input DESC
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT *

    FROM nilai n

    JOIN mata_pelajaran m
    ON n.id_mapel = m.id_mapel

    WHERE
    n.id_siswa='$id_siswa'

    ORDER BY
    n.tanggal_input DESC
    ");

}

while($data = mysqli_fetch_assoc($query)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $data['nama_mapel']; ?></td>

    <td><?= $data['jenis_nilai']; ?></td>

    <td><?= $data['nama_penilaian']; ?></td>

    <td><?= $data['nilai']; ?></td>

    <td><?= $data['tanggal_input']; ?></td>

</tr>

<?php } ?>

</table>

<?php } ?>

</div>
</div>

</body>
</html>