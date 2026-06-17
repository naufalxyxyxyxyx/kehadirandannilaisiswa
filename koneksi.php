<?php
$conn = mysqli_connect("localhost", "root", "12345678", "data_sekolah");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>