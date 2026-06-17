<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM kelas
WHERE id_kelas='$id'
");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['simpan'])){

    $nama_kelas = $_POST['nama_kelas'];
    $id_guru = $_POST['id_guru'];

    mysqli_query($conn,"
    UPDATE kelas
    SET
        nama_kelas='$nama_kelas',
        id_guru='$id_guru'
    WHERE id_kelas='$id'
    ");

    echo "
    <script>
        alert('Data kelas berhasil diubah');
        window.location='data_kelas.php';
    </script>
    ";
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Edit Kelas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h2>Edit Kelas</h2>
</div>

<div class="container">
<div class="card">

<a href="data_kelas.php" class="btn">
    ⬅ Kembali
</a>

<br><br>

<form method="POST">

<table width="100%">

<tr>
    <td width="200">Nama Kelas</td>
    <td>
        <input
            type="text"
            name="nama_kelas"
            value="<?= $data['nama_kelas']; ?>"
            required
        >
    </td>
</tr>

<tr>
    <td>Wali Kelas</td>
    <td>

```
    <select name="id_guru" required>

        <option value="">-- Pilih Wali Kelas --</option>

        <?php

        $guru = mysqli_query($conn,"
        SELECT *
        FROM guru
        WHERE id_guru NOT IN (
            SELECT id_guru
            FROM kelas
            WHERE id_kelas != '$id'
            AND id_guru IS NOT NULL
        )
        OR id_guru = '$data[id_guru]'
        ORDER BY nama_guru
        ");

        while($g = mysqli_fetch_assoc($guru)){

            $selected = '';

            if($g['id_guru'] == $data['id_guru']){
                $selected = 'selected';
            }

            echo "
            <option value='$g[id_guru]' $selected>
                $g[nama_guru]
            </option>
            ";
        }

        ?>

    </select>

</td>
```

</tr>

<tr>
    <td></td>
    <td>

    <button
        type="submit"
        name="simpan"
        class="btn"
    >
        💾 Simpan Perubahan
    </button>

</td>

</tr>

</table>

</form>

</div>
</div>

</body>
</html>
