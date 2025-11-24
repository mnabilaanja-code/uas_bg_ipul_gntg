<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM prodi WHERE id_prodi=$id")
);

if(isset($_POST['submit'])){
    $id_kampus = $_POST['id_kampus'];
    $nama_prodi = $_POST['nama_prodi'];

    mysqli_query($koneksi,
    "UPDATE prodi SET id_kampus='$id_kampus', nama_prodi='$nama_prodi'
     WHERE id_prodi=$id");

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

<h3>Edit Prodi</h3>

<form method="POST">

    <label>Pilih Kampus</label>
    <select name="id_kampus" class="form-control mb-2">
        <?php
        $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
        while($k = mysqli_fetch_assoc($kampus)){
            $selected = ($k['id_kampus'] == $data['id_kampus']) ? "selected" : "";
            echo "<option value='$k[id_kampus]' $selected>$k[nama_kampus]</option>";
        }
        ?>
    </select>

    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control mb-2"
           value="<?= $data['nama_prodi'] ?>">

    <button class="btn btn-warning" name="submit">Update</button>
</form>

</body>
</html>
