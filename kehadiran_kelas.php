<?php include "koneksi.php"; ?>
<link rel="stylesheet" href="style.css">

<?php
$id_kelas = $_GET['id'];
$tanggal = date('Y-m-d');

$kelas = mysqli_query($conn, "
SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas'
");
$k = mysqli_fetch_array($kelas);

// ambil siswa + kehadiran hari ini
$siswa = mysqli_query($conn, "
SELECT siswa.*, kehadiran.status 
FROM siswa
LEFT JOIN kehadiran 
ON siswa.id_siswa = kehadiran.id_siswa 
AND kehadiran.tanggal = '$tanggal'
WHERE siswa.id_kelas = '$id_kelas'
");

if(isset($_POST['simpan'])){

    if(!isset($_POST['status'])){
        echo "<script>alert('Pilih absensi dulu');</script>";
    } else {

        foreach($_POST['status'] as $id_siswa => $status){

            if($status == '') continue;

            $cek = mysqli_query($conn, "
            SELECT * FROM kehadiran 
            WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'
            ");

            if(mysqli_num_rows($cek) > 0){

                mysqli_query($conn, "
                UPDATE kehadiran 
                SET status='$status'
                WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'
                ");

            } else {

                mysqli_query($conn, "
                INSERT INTO kehadiran (id_siswa, tanggal, status)
                VALUES ('$id_siswa','$tanggal','$status')
                ");
            }
        }

        echo "<script>alert('Kehadiran berhasil disimpan'); 
        location.href='hasil_kehadiran.php?id=$id_kelas';</script>";
    }
}
?>

<div class="container">
<div class="card">

<h2>kehadiran Kelas <?= $k['nama_kelas'] ?></h2>

<form method="POST">

<table>
<tr>
<th>Nama</th>
<th>Hadir</th>
<th>Izin</th>
<th>Sakit</th>
<th>Alfa</th>
</tr>

<?php while($d = mysqli_fetch_array($siswa)){ ?>
<tr>
<td><?= $d['nama_siswa'] ?></td>

<td>
<input type="radio" name="status[<?= $d['id_siswa'] ?>]" value="Hadir"
<?= ($d['status']=='Hadir') ? 'checked' : '' ?>>
</td>

<td>
<input type="radio" name="status[<?= $d['id_siswa'] ?>]" value="Izin"
<?= ($d['status']=='Izin') ? 'checked' : '' ?>>
</td>

<td>
<input type="radio" name="status[<?= $d['id_siswa'] ?>]" value="Sakit"
<?= ($d['status']=='Sakit') ? 'checked' : '' ?>>
</td>

<td>
<input type="radio" name="status[<?= $d['id_siswa'] ?>]" value="Alfa"
<?= ($d['status']=='Alfa') ? 'checked' : '' ?>>
</td>

</tr>
<?php } ?>

</table>

<br>
<div style="margin-top:20px;">
    <b>Total:</b><br>
    Hadir: <span id="Hadir">0</span> |
    Izin: <span id="Izin">0</span> |
    Sakit: <span id="Sakit">0</span> |
    Alfa: <span id="Alfa">0</span>
</div>
<br>
<button class="btn" name="simpan">Simpan</button>
<a class="btn" href="data_kelas.php">Kembali</a>

</form>

</div>
</div>
</div>
</div>

<script src="script.js"></script>

<script>

function hitungAbsensi(){

    var hadir = document.querySelectorAll('input[value="Hadir"]:checked').length;
    var izin = document.querySelectorAll('input[value="Izin"]:checked').length;
    var sakit = document.querySelectorAll('input[value="Sakit"]:checked').length;
    var alfa = document.querySelectorAll('input[value="Alfa"]:checked').length;

    document.getElementById("Hadir").innerHTML = hadir;
    document.getElementById("Izin").innerHTML = izin;
    document.getElementById("Sakit").innerHTML = sakit;
    document.getElementById("Alfa").innerHTML = alfa;
}

setInterval(hitungAbsensi, 100);

</script>