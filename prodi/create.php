<?php
include "../koneksi.php";

if(isset($_POST['submit'])){
    $id_kampus = $_POST['id_kampus'];
    $nama_prodi = $_POST['nama_prodi'];

    mysqli_query($koneksi,
    "INSERT INTO prodi(id_kampus, nama_prodi)
     VALUES('$id_kampus', '$nama_prodi')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>Tambah Prodi</h3>

<form method="POST">

    <label>Pilih Kampus</label>
    <select name="id_kampus" class="form-control mb-2">
        <?php
        $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
        while($k = mysqli_fetch_assoc($kampus)){
            echo "<option value='$k[id_kampus]'>$k[nama_kampus]</option>";
        }
        ?>
    </select>

    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control mb-2">

    <button class="btn btn-success" name="submit">Simpan</button>
</form>

</body>
</html>
