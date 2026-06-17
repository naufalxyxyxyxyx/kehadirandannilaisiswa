<?php
session_start();
include "koneksi.php";

if($_SESSION['role'] != 'guru'){
    header("Location: dashboard.php");
    exit;
}

$id_guru = $_SESSION['id_guru'];

$query = mysqli_query($conn,"
SELECT 
j.hari,
j.jam_mulai,
j.jam_selesai,
m.nama_mapel,
k.nama_kelas
FROM jadwal_pelajaran j
JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel
JOIN kelas k ON j.id_kelas = k.id_kelas
WHERE m.id_guru = '$id_guru'
ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
j.jam_mulai
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>📅 Jadwal Mengajar Saya</h2>
    <a class="btn" href="dashboard.php">Kembali</a>
</div>

<div class="container">
<div class="card">

<table border="1" width="100%">
<tr>
    <th>Hari</th>
    <th>Jam</th>
    <th>Mapel</th>
    <th>Kelas</th>
</tr>

<?php while($d = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?= $d['hari']; ?></td>
    <td><?= $d['jam_mulai']; ?> - <?= $d['jam_selesai']; ?></td>
    <td><?= $d['nama_mapel']; ?></td>
    <td><?= $d['nama_kelas']; ?></td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>