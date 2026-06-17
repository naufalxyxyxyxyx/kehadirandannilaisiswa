<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "
    <script>
        alert('Akses ditolak!');
        window.location='dashboard.php';
    </script>
    ";
    exit;
}

include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM jadwal_pelajaran
WHERE id_jadwal='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['simpan'])){

    $id_kelas = $_POST['id_kelas'];
    $id_mapel = $_POST['id_mapel'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    mysqli_query($conn,"
    UPDATE jadwal_pelajaran
    SET
        id_kelas='$id_kelas',
        id_mapel='$id_mapel',
        hari='$hari',
        jam_mulai='$jam_mulai',
        jam_selesai='$jam_selesai'
    WHERE id_jadwal='$id'
    ");

    echo "
    <script>
        alert('Jadwal berhasil diubah');
        window.location='data_jadwal.php';
    </script>
    ";
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Edit Jadwal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Edit Jadwal Pelajaran</h2>
</div>

<div class="container">
<div class="card">

<form method="POST">

<label>Kelas</label>

<select name="id_kelas" required>

<?php

$kelas = mysqli_query($conn,"
SELECT *
FROM kelas
ORDER BY nama_kelas
");

while($k = mysqli_fetch_assoc($kelas)){

    $selected = '';

    if($k['id_kelas'] == $data['id_kelas']){
        $selected = 'selected';
    }

?>

<option
value="<?= $k['id_kelas']; ?>"
<?= $selected; ?>
>
<?= $k['nama_kelas']; ?>
</option>

<?php } ?>

</select>

<br><br>

<label>Mata Pelajaran</label>

<select name="id_mapel" required>

<?php

$mapel = mysqli_query($conn,"
SELECT *
FROM mata_pelajaran
ORDER BY nama_mapel
");

while($m = mysqli_fetch_assoc($mapel)){

    $selected = '';

    if($m['id_mapel'] == $data['id_mapel']){
        $selected = 'selected';
    }

?>

<option
value="<?= $m['id_mapel']; ?>"
<?= $selected; ?>
>
<?= $m['nama_mapel']; ?>
</option>

<?php } ?>

</select>

<br><br>

<label>Hari</label>

<select name="hari" required>

<option value="Senin" <?= $data['hari']=='Senin'?'selected':''; ?>>
Senin
</option>

<option value="Selasa" <?= $data['hari']=='Selasa'?'selected':''; ?>>
Selasa
</option>

<option value="Rabu" <?= $data['hari']=='Rabu'?'selected':''; ?>>
Rabu
</option>

<option value="Kamis" <?= $data['hari']=='Kamis'?'selected':''; ?>>
Kamis
</option>

<option value="Jumat" <?= $data['hari']=='Jumat'?'selected':''; ?>>
Jumat
</option>

<option value="Sabtu" <?= $data['hari']=='Sabtu'?'selected':''; ?>>
Sabtu
</option>

</select>

<br><br>

<label>Jam Mulai</label>

<input
type="time"
name="jam_mulai"
value="<?= $data['jam_mulai']; ?>"
required

>

<br><br>

<label>Jam Selesai</label>

<input
type="time"
name="jam_selesai"
value="<?= $data['jam_selesai']; ?>"
required

>

<br><br>

<button
type="submit"
name="simpan"
class="btn"

>

💾 Simpan Perubahan </button>

<a
href="data_jadwal.php"
class="btn"

>

⬅ Kembali </a>

</form>

</div>
</div>

</body>
</html>
