<?php
session_start();
include "koneksi.php";

$id_guru = $_SESSION['id_guru'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Nilai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Input Nilai Siswa</h2>
</div>

<div class="container">
<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<form method="POST">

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

    <label>Mata Pelajaran</label>

    <select name="id_mapel" required>

        <option value="">
            -- Pilih Mata Pelajaran --
        </option>

        <?php

        $mapel = mysqli_query($conn,"
        SELECT *
        FROM mata_pelajaran
        WHERE id_guru='$id_guru'
        ");

        while($m = mysqli_fetch_assoc($mapel)){
        ?>

        <option value="<?= $m['id_mapel']; ?>">
            <?= $m['nama_mapel']; ?>
        </option>

        <?php } ?>

    </select>

    <label>Jenis Nilai</label>

    <select name="jenis_nilai" required>

        <option value="Tugas">Tugas</option>
        <option value="UTS">UTS</option>
        <option value="UAS">UAS</option>

    </select>

    <label>Nama Penilaian</label>

    <input
        type="text"
        name="nama_penilaian"
        placeholder="Contoh : Tugas 1 HTML"
        required
    >

    <br><br>

    <button
        type="submit"
        name="tampil"
        class="btn"
    >
        Tampilkan Siswa
    </button>

</form>

<?php

if(isset($_POST['tampil'])){

    $id_kelas = $_POST['id_kelas'];
    $id_mapel = $_POST['id_mapel'];
    $jenis_nilai = $_POST['jenis_nilai'];
    $nama_penilaian = $_POST['nama_penilaian'];

    $siswa = mysqli_query($conn,"
    SELECT *
    FROM siswa
    WHERE id_kelas='$id_kelas'
    ORDER BY nama_siswa
    ");

?>

<hr>

<form action="simpan_nilai.php" method="POST">

    <input
        type="hidden"
        name="id_mapel"
        value="<?= $id_mapel; ?>"
    >

    <input
        type="hidden"
        name="jenis_nilai"
        value="<?= $jenis_nilai; ?>"
    >

    <input
        type="hidden"
        name="nama_penilaian"
        value="<?= $nama_penilaian; ?>"
    >

    <table>

        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Nilai</th>
        </tr>

        <?php

        $no = 1;

        while($s = mysqli_fetch_assoc($siswa)){
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td>

                <?= $s['nama_siswa']; ?>

                <input
                    type="hidden"
                    name="id_siswa[]"
                    value="<?= $s['id_siswa']; ?>"
                >

            </td>

            <td>

                <input
                    type="number"
                    name="nilai[]"
                    min="0"
                    max="100"
                    required
                >

            </td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <button
        type="submit"
        name="simpan"
        class="btn"
    >
        💾 Simpan Semua Nilai
    </button>

</form>

<?php } ?>

</div>
</div>

</body>
</html>