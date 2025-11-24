<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM kampus WHERE id_kampus=$id")
);

if(isset($_POST['submit'])){
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,
    "UPDATE kampus SET nama_kampus='$nama', alamat='$alamat' WHERE id_kampus=$id");

    header("Location: index.php");
}
?>

<form method="POST" class="p-4">
    <input type="text" name="nama_kampus" class="form-control mb-2"
    value="<?= $data['nama_kampus'] ?>">

    <input type="text" name="alamat" class="form-control mb-2"
    value="<?= $data['alamat'] ?>">

    <button class="btn btn-warning" name="submit">Update</button>
</form>
