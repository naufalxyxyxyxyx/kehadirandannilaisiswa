<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = $_POST['password'];

    // ==========================
    // LOGIN ADMIN / GURU
    // ==========================

    $query = mysqli_query(
        $conn,
        "SELECT * FROM user
        WHERE username='$username'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        if($password == $data['password']){

            $_SESSION['id_user']
            = $data['id_user'];

            $_SESSION['username']
            = $data['username'];

            $_SESSION['role']
            = $data['role'];

            // LOGIN GURU
            if($data['role'] == 'guru'){

                $guru = mysqli_query(
                    $conn,
                    "SELECT * FROM guru
                    WHERE id_user='".$data['id_user']."'"
                );

                if(mysqli_num_rows($guru) > 0){

                    $dataGuru =
                    mysqli_fetch_assoc($guru);

                    $_SESSION['id_guru']
                    = $dataGuru['id_guru'];

                    $_SESSION['nama_guru']
                    = $dataGuru['nama_guru'];

                }
            }

            header("Location: dashboard.php");
            exit();

        }else{

            echo "
            <script>
                alert('Password salah!');
            </script>
            ";
        }

    }else{

        // ==========================
        // LOGIN SISWA PAKAI NIS
        // Username = NIS
        // Password = NIS
        // ==========================

        $siswa = mysqli_query(
            $conn,
            "SELECT * FROM siswa
            WHERE nis='$username'"
        );

        if(mysqli_num_rows($siswa) > 0){

            $dataSiswa =
            mysqli_fetch_assoc($siswa);

            if($password == $dataSiswa['nis']){

                $_SESSION['role']
                = 'siswa';

                $_SESSION['id_siswa']
                = $dataSiswa['id_siswa'];

                $_SESSION['nama_siswa']
                = $dataSiswa['nama_siswa'];

                $_SESSION['nis']
                = $dataSiswa['nis'];

                $_SESSION['id_kelas'] 
                = $dataSiswa['id_kelas'];

                header("Location: dashboard.php");
                exit();

            }else{

                echo "
                <script>
                    alert('Password siswa salah!');
                </script>
                ";
            }

        }else{

            echo "
            <script>
                alert('Username / NIS tidak ditemukan!');
            </script>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Login - Sistem Informasi Presensi dan Pengelolaan Nilai Siswa
</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="bg-login">

<div class="login-box">

    <img src="img/logo.png" class="login-logo">

    <h2>Login</h2>

    <p>
        Sistem Informasi Presensi dan Pengelolaan Nilai Siswa
    </p>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username / NIS"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button
            type="submit"
            name="login"
        >
            Login
        </button>

    </form>

</div>

</body>
</html>