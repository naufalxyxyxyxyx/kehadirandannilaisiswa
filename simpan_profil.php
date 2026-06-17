<?php

session_start();
include "koneksi.php";

$username_lama = $_SESSION['username'];

$username = $_POST['username'];
$password = $_POST['password'];

if($_SESSION['role'] == 'guru'){

    $id_guru = $_SESSION['id_guru'];

    if($_FILES['foto']['name'] != ''){

        $foto = time().'_'.$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            'img/profil/'.$foto
        );

        mysqli_query($conn,"
        UPDATE guru
        SET foto='$foto'
        WHERE id_guru='$id_guru'
        ");
    }

}elseif($_SESSION['role'] == 'siswa'){

    $id_siswa = $_SESSION['id_siswa'];

    if($_FILES['foto']['name'] != ''){

        $foto = time().'_'.$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            'img/profil/'.$foto
        );

        mysqli_query($conn,"
        UPDATE siswa
        SET foto='$foto'
        WHERE id_siswa='$id_siswa'
        ");
    }
}

if($password != ''){

    mysqli_query($conn,"
    UPDATE user
    SET
    username='$username',
    password='$password'
    WHERE username='$username_lama'
    ");

}else{

    mysqli_query($conn,"
    UPDATE user
    SET
    username='$username'
    WHERE username='$username_lama'
    ");
}

$_SESSION['username'] = $username;

echo "
<script>
alert('Profil berhasil diupdate');
window.location='profil.php';
</script>
";

?>
