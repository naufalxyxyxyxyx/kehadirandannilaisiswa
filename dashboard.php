<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}

$isWali = false;

if($_SESSION['role'] == 'guru'){

    $id_guru = $_SESSION['id_guru'];

    $cekWali = mysqli_query($conn,"
    SELECT *
    FROM kelas
    WHERE id_guru='$id_guru'
    ");

    if(mysqli_num_rows($cekWali) > 0){
        $isWali = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="bg-dashboard">
<div class="navbar">

    <div class="nav-brand">

        <img src="img/logo.png" class="nav-logo">

        <div>
            <h2>Sistem Informasi Presensi dan Pengelolaan Nilai Siswa</h2>
            <small>SMK Pelita Bangsa</small>
        </div>

    </div>

   <div class="nav-right">

    <p>
        Login sebagai :
        <b><?= ucfirst($_SESSION['role']); ?></b>
    </p>

    <a class="btn" href="profil.php">
        👤 Profil
    </a>

    <a class="btn" href="logout.php">
        🚪 Logout
    </a>

</div>
</div>

  
<div class="container">
<div class="card">

<h3>Dashboard</h3>
<div class="welcome-box">
    <h2>Selamat Datang 👋</h2>

    <p>
        <?php
        if($_SESSION['role']=='guru'){
            echo $_SESSION['nama_guru'];
        }elseif($_SESSION['role']=='siswa'){
            echo $_SESSION['nama_siswa'];
        }else{
            echo ucfirst($_SESSION['role']);
        }
        ?>
    </p>
</div>

<div class="menu">

    <!-- ADMIN -->
    <?php if($_SESSION['role'] == 'admin'){ ?>

<a class="menu-card" href="data_kelas.php">
    <span class="menu-icon">📚</span>
    <span class="menu-title">Data Kelas</span>
    <span class="menu-desc">Kelola seluruh data kelas</span>
</a>

<a class="menu-card" href="data_siswa.php">
    <span class="menu-icon">👨‍🎓</span>
    <span class="menu-title">Data Siswa</span>
    <span class="menu-desc">Kelola data siswa sekolah</span>
</a>

<a class="menu-card" href="data_guru.php">
    <span class="menu-icon">👨‍🏫</span>
    <span class="menu-title">Data Guru</span>
    <span class="menu-desc">Kelola data guru sekolah</span>
</a>

<a class="menu-card" href="data_mapel.php">
    <span class="menu-icon">📖</span>
    <span class="menu-title">Mata Pelajaran</span>
    <span class="menu-desc">Kelola mata pelajaran</span>
</a>

<a class="menu-card" href="data_jadwal.php">
    <span class="menu-icon">🗓️</span>
    <span class="menu-title">Jadwal Pelajaran</span>
    <span class="menu-desc">Atur jadwal pembelajaran</span>
</a>

<a class="menu-card" href="rekap.php">
    <span class="menu-icon">📊</span>
    <span class="menu-title">Rekap Presensi</span>
    <span class="menu-desc">Lihat rekap kehadiran siswa</span>
</a>

<a class="menu-card" href="laporan_nilai.php">
    <span class="menu-icon">📝</span>
    <span class="menu-title">Laporan Nilai</span>
    <span class="menu-desc">Lihat seluruh laporan nilai</span>
</a>

<?php } ?>


    <!-- GURU -->
   <?php if($_SESSION['role'] == 'guru'){ ?>

<a class="menu-card" href="data_kelas.php">
    <span class="menu-icon">📅</span>
    <span class="menu-title">Input Presensi</span>
    <span class="menu-desc">Input kehadiran siswa</span>
</a>

<a class="menu-card" href="input_nilai.php">
    <span class="menu-icon">📝</span>
    <span class="menu-title">Input Nilai</span>
    <span class="menu-desc">Masukkan nilai siswa</span>
</a>

<a class="menu-card" href="rekap.php">
    <span class="menu-icon">📊</span>
    <span class="menu-title">Rekap Presensi</span>
    <span class="menu-desc">Lihat rekap kehadiran</span>
</a>

<a class="menu-card" href="jadwal_guru.php">
    <span class="menu-icon">🗓️</span>
    <span class="menu-title">Jadwal Saya</span>
    <span class="menu-desc">Lihat jadwal mengajar</span>
</a>

<a class="menu-card" href="laporan_nilai.php">
    <span class="menu-icon">📈</span>
    <span class="menu-title">Laporan Nilai</span>
    <span class="menu-desc">Lihat hasil penilaian siswa</span>
</a>

<a class="menu-card" href="cetak_raport.php">
    <span class="menu-icon">📄</span>
    <span class="menu-title">Cetak Raport</span>
    <span class="menu-desc">Cetak raport siswa wali kelas</span>
</a>

<?php } ?>



    <!-- SISWA -->
   <?php if($_SESSION['role'] == 'siswa'){ ?>

<a class="menu-card" href="presensi_saya.php">
    <span class="menu-icon">📅</span>
    <span class="menu-title">Presensi Saya</span>
    <span class="menu-desc">Lihat riwayat kehadiran</span>
</a>

<a class="menu-card" href="jadwal_siswa.php">
    <span class="menu-icon">🗓️</span>
    <span class="menu-title">Jadwal Saya</span>
    <span class="menu-desc">Lihat jadwal pelajaran</span>
</a>

<a class="menu-card" href="nilai_saya.php">
    <span class="menu-icon">📝</span>
    <span class="menu-title">Nilai Saya</span>
    <span class="menu-desc">Lihat hasil belajar</span>
</a>

<?php } ?>

    <!-- KEPALA SEKOLAH -->
   <?php if($_SESSION['role'] == 'kepala_sekolah'){ ?>

<a class="menu-card" href="rekap.php">
    <span class="menu-icon">📊</span>
    <span class="menu-title">Laporan Presensi</span>
    <span class="menu-desc">Monitoring kehadiran siswa</span>
</a>

<a class="menu-card" href="laporan_nilai.php">
    <span class="menu-icon">📝</span>
    <span class="menu-title">Laporan Nilai</span>
    <span class="menu-desc">Monitoring hasil belajar siswa</span>
</a>

<?php } ?>

</div>

</div>
</div>

</body>
</html>