<?php
include "../koneksi.php";

if(isset($_POST['submit'])){
    $nama = $_POST['nama_mahasiswa'];
    $nim = $_POST['nim'];
    $alamat = $_POST['alamat_mahasiswa'];
    $id_prodi = $_POST['id_prodi'];

    mysqli_query($koneksi,
    "INSERT INTO profile_mahasiswa(id_prodi, nama_mahasiswa, nim, alamat_mahasiswa)
     VALUES('$id_prodi', '$nama', '$nim', '$alamat')");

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

<h3>Tambah Profil Mahasiswa</h3>

<form method="POST">

    <label>Pilih Prodi (yang belum punya profil)</label>
    <select name="id_prodi" class="form-control mb-2">
        <?php
        $sql = "
            SELECT * FROM prodi
            
        ";
        $prodi = mysqli_query($koneksi, $sql);

        while($p = mysqli_fetch_assoc($prodi)){
            echo "<option value='$p[id_prodi]'>$p[nama_prodi]</option>";
        }
        ?>
    </select>

    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control mb-2">

    <label>NIM</label>
    <input type="text" name="nim" class="form-control mb-2">

    <label>Alamat</label>
    <textarea name="alamat_mahasiswa" class="form-control mb-2"></textarea>

    <button class="btn btn-success" name="submit">Simpan</button>

</form>

</body>
</html>
