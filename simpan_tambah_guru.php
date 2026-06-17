<?php

include "koneksi.php";

$nama_guru = $_POST['nama_guru'];
$nip       = $_POST['nip'];
$email     = $_POST['email'];
$no_hp     = $_POST['no_hp'];
$username  = $_POST['username'];
$password  = $_POST['password'];

$cek = mysqli_query($conn,"
SELECT *
FROM user
WHERE username='$username'
");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
    alert('Username sudah digunakan!');
    window.location='tambah_guru.php';
    </script>
    ";

    exit();
}

mysqli_query($conn,"
INSERT INTO user(
    username,
    password,
    role
)
VALUES(
    '$username',
    '$password',
    'guru'
)
");

$id_user = mysqli_insert_id($conn);

mysqli_query($conn,"
INSERT INTO guru(
    nama_guru,
    nip,
    email,
    no_hp,
    id_user
)
VALUES(
    '$nama_guru',
    '$nip',
    '$email',
    '$no_hp',
    '$id_user'
)
");

echo "
<script>
alert('Data guru berhasil ditambahkan!');
window.location='data_guru.php';
</script>
";
?>