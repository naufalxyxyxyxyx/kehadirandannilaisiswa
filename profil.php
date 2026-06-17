<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$username = isset($_SESSION['username'])
? $_SESSION['username']
: '-';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Profil Saya</h2>
</div>

<div class="container">
<div class="card">

<a href="dashboard.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<?php

/* =====================
   GURU
===================== */

if($role == "guru"){

    $data = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT *
    FROM guru
    WHERE id_guru='".$_SESSION['id_guru']."'
    "));
?>

<center>

<?php
$foto = !empty($data['foto'])
? "img/profil/".$data['foto']
: "img/profil/default.png";
?>

<img
src="<?= $foto; ?>"
width="150"
height="150"
style="
border-radius:50%;
object-fit:cover;
border:4px solid #c79a2b;
">

</center>

<br>

<h3>Data Guru</h3>

<table>

<tr>
    <td>Nama Guru</td>
    <td><?= $data['nama_guru']; ?></td>
</tr>

<tr>
    <td>Username</td>
    <td><?= $username; ?></td>
</tr>

<tr>
    <td>Role</td>
    <td>Guru</td>
</tr>

</table>

<?php
}

/* =====================
   SISWA
===================== */

elseif($role == "siswa"){

    $data = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT s.*, k.nama_kelas

    FROM siswa s

    LEFT JOIN kelas k
    ON s.id_kelas = k.id_kelas

    WHERE s.id_siswa='".$_SESSION['id_siswa']."'
    "));
?>

<center>

<?php
$foto = !empty($data['foto'])
? "img/profil/".$data['foto']
: "img/profil/default.png";
?>

<img
src="<?= $foto; ?>"
width="150"
height="150"
style="
border-radius:50%;
object-fit:cover;
border:4px solid #c79a2b;
">

</center>

<br>

<h3>Data Siswa</h3>

<table>

<tr>
    <td>Nama Siswa</td>
    <td><?= $data['nama_siswa']; ?></td>
</tr>

<tr>
    <td>Kelas</td>
    <td><?= $data['nama_kelas']; ?></td>
</tr>



<tr>
    <td>Role</td>
    <td>Siswa</td>
</tr>

</table>

<?php
}

/* =====================
   ADMIN
===================== */

elseif($role == "admin"){
?>

<center>

<img
src="img/profil/default.png"
width="150"
height="150"
style="
border-radius:50%;
object-fit:cover;
border:4px solid #c79a2b;
">

</center>

<br>

<h3>Data Admin</h3>

<table>

<tr>
    <td>Username</td>
    <td><?= $username; ?></td>
</tr>

<tr>
    <td>Role</td>
    <td>Admin</td>
</tr>

</table>

<?php
}

/* =====================
   KEPALA SEKOLAH
===================== */

elseif($role == "kepala_sekolah"){
?>

<center>

<img
src="img/profil/default.png"
width="150"
height="150"
style="
border-radius:50%;
object-fit:cover;
border:4px solid #c79a2b;
">

</center>

<br>

<h3>Data Kepala Sekolah</h3>

<table>

<tr>
    <td>Username</td>
    <td><?= $username; ?></td>
</tr>

<tr>
    <td>Role</td>
    <td>Kepala Sekolah</td>
</tr>

</table>

<?php
}
?>

<br>

<a href="edit_profil.php" class="btn">
    ✏ Edit Profil
</a>

<a href="hapus_foto.php" class="btn">
    🗑 Hapus Foto
</a>

</div>
</div>

</body>
</html>