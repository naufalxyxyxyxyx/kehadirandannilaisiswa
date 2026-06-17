<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['simpan'])){

    $id_kelas = $_POST['id_kelas'];
    $id_mapel = $_POST['id_mapel'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    mysqli_query($conn,"
    INSERT INTO jadwal_pelajaran(
        id_kelas,
        id_mapel,
        hari,
        jam_mulai,
        jam_selesai
    )
    VALUES(
        '$id_kelas',
        '$id_mapel',
        '$hari',
        '$jam_mulai',
        '$jam_selesai'
    )
    ");

    echo "<script>
    alert('Jadwal berhasil ditambahkan');
    window.location='data_jadwal.php';
    </script>";
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Tambah Jadwal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Tambah Jadwal Pelajaran</h2>

<form method="POST">

<label>Kelas</label> <select name="id_kelas" required>

<?php
$kelas = mysqli_query($conn,"SELECT * FROM kelas ORDER BY nama_kelas");
while($k = mysqli_fetch_assoc($kelas)){
?>

<option value="<?= $k['id_kelas']; ?>">
<?= $k['nama_kelas']; ?>
</option>
<?php } ?>
</select>

<br><br>

<label>Mata Pelajaran</label> <select name="id_mapel" required>

<?php
$mapel = mysqli_query($conn,"SELECT * FROM mata_pelajaran ORDER BY nama_mapel");
while($m = mysqli_fetch_assoc($mapel)){
?>

<option value="<?= $m['id_mapel']; ?>">
<?= $m['nama_mapel']; ?>
</option>
<?php } ?>
</select>

<br><br>

<label>Hari</label> <select name="hari">

<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>
</select>

<br><br>

<label>Jam Mulai</label> <input type="time" name="jam_mulai" required>

<br><br>

<label>Jam Selesai</label> <input type="time" name="jam_selesai" required>

<br><br>

<button type="submit" name="simpan" class="btn">
💾 Simpan
</button>

<a href="data_jadwal.php" class="btn">
⬅ Kembali
</a>

</form>

</div>
</div>

</body>
</html>
