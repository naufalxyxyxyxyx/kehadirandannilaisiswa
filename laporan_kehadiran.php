<?php
include "koneksi.php";

$data = mysqli_query($conn, "
    SELECT siswa.nama, presensi.tanggal, presensi.status
    FROM presensi
    JOIN siswa ON presensi.id_siswa = siswa.id_siswa
");
?>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php while($d = mysqli_fetch_array($data)) { ?>
<tr>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['tanggal'] ?></td>
    <td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>