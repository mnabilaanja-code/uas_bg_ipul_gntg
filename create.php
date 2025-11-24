<?php
include "koneksi.php";

if(isset($_POST['submit'])){
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,
    "INSERT INTO kampus(nama_kampus,alamat) VALUES('$nama','$alamat')");

    header("Location: index.php");
}
?>

<form method="POST" class="p-4">
    <input type="text" name="nama_kampus" class="form-control mb-2" placeholder="Nama Kampus">
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat">
    <button class="btn btn-success" name="submit">Simpan</button>
</form>
