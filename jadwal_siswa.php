
<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'siswa'){
    header("Location: dashboard.php");
    exit;
}

$id_kelas = $_SESSION['id_kelas'];

$query = mysqli_query($conn,"
SELECT 
j.hari,
j.jam_mulai,
j.jam_selesai,
m.nama_mapel,
g.nama_guru
FROM jadwal_pelajaran j
JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel
JOIN guru g ON m.id_guru = g.id_guru
WHERE j.id_kelas = '$id_kelas'
ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
j.jam_mulai
");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>📅 Jadwal Saya</h2>
    <a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

</div>

<div class="container">
<div class="card">

<table border="1" width="100%">
<tr>
    <th>Hari</th>
    <th>Jam</th>
    <th>Mapel</th>
    <th>Guru</th>
</tr>

<?php while($d = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?= $d['hari']; ?></td>
    <td><?= $d['jam_mulai']; ?> - <?= $d['jam_selesai']; ?></td>
    <td><?= $d['nama_mapel']; ?></td>
    <td><?= $d['nama_guru']; ?></td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>