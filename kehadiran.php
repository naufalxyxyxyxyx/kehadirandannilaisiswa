<?php
session_start();
include "koneksi.php";
?>

<h2>Kehadiran Siswa</h2>

<form method="GET">
    <select name="id_kelas" required>
        <option value="">-- Pilih Kelas --</option>

        <?php
        $kelas = mysqli_query($conn, "SELECT * FROM kelas");
        while ($k = mysqli_fetch_array($kelas)) {
            echo "<option value='$k[id_kelas]'>$k[nama_kelas]</option>";
        }
        ?>
    </select>

    <button type="submit">Tampilkan</button>
</form>

<br>

<?php
if (isset($_GET['id_kelas'])) {
    $id_kelas = $_GET['id_kelas'];
?>

<form method="POST" action="">
<table border="1">
<tr>
    <th>Nama Siswa</th>
    <th>Status</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas='$id_kelas'");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?php echo $d['nama_siswa']; ?></td>
    <td>
        <select name="status[<?php echo $d['id_siswa']; ?>]">
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
        </select>
    </td>
</tr>
<?php } ?>

</table>

<br>
<button type="submit" name="simpan">Simpan Kehadiran</button>
</form>

<?php } ?>

<?php
if (isset($_POST['simpan'])) {
    $tanggal = date("Y-m-d");

    foreach ($_POST['status'] as $id_siswa => $status) {
        mysqli_query($conn, "INSERT INTO kehadiran (id_siswa, tanggal, status)
        VALUES ('$id_siswa', '$tanggal', '$status')");
    }

    echo "<script>alert('Kehadiran berhasil disimpan!'); window.location='presensi.php';</script>";
}
?>