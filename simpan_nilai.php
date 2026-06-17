<?php

session_start();
include "koneksi.php";

$id_guru = $_SESSION['id_guru'];

$id_mapel = $_POST['id_mapel'];
$jenis_nilai = $_POST['jenis_nilai'];
$nama_penilaian = $_POST['nama_penilaian'];

$id_siswa = $_POST['id_siswa'];
$nilai = $_POST['nilai'];

for($i = 0; $i < count($id_siswa); $i++){

    mysqli_query($conn,"
    INSERT INTO nilai(
        id_siswa,
        id_mapel,
        id_guru,
        jenis_nilai,
        nama_penilaian,
        nilai,
        tanggal_input
    )
    VALUES(
        '".$id_siswa[$i]."',
        '$id_mapel',
        '$id_guru',
        '$jenis_nilai',
        '$nama_penilaian',
        '".$nilai[$i]."',
        CURDATE()
    )
    ");
}

echo "
<script>
alert('Nilai berhasil disimpan');
window.location='laporan_nilai.php';
</script>
";

?>