<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

$nama = "";
$username = $_SESSION['username'] ?? "";

if($role == "guru"){

    $data = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT *
    FROM guru
    WHERE id_guru='".$_SESSION['id_guru']."'
    "));

    $nama = $data['nama_guru'];

}elseif($role == "siswa"){

    $data = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT *
    FROM siswa
    WHERE id_siswa='".$_SESSION['id_siswa']."'
    "));

    $nama = $data['nama_siswa'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Edit Profil</h2>
</div>

<div class="container">
<div class="card">

<a href="profil.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<form
action="simpan_profil.php"
method="POST"
enctype="multipart/form-data"
>

<?php if($role == "guru" || $role == "siswa"){ ?>

<label>Nama</label>

<input
type="text"
name="nama"
value="<?= $nama; ?>"
required
>

<?php } ?>

<?php if($role != "siswa"){ ?>

<label>Username</label>

<input
type="text"
name="username"
value="<?= $username; ?>"
required
>

<?php } ?>

<label>Password Baru</label>

<input
type="password"
name="password"
placeholder="Kosongkan jika tidak diganti"
>

<label>Foto Profil</label>

<input
type="file"
name="foto"
accept="image/*"
>

<br><br>

<button
type="submit"
name="simpan"
class="btn"
>
💾 Simpan
</button>

<a
href="hapus_foto.php"
class="btn"
onclick="return confirm('Yakin ingin menghapus foto?')"
>
🗑 Hapus Foto
</a>

</form>

</div>
</div>

</body>
</html>