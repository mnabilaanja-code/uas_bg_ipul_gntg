<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, 
        "SELECT * FROM profile_mahasiswa WHERE id_profile=$id"
    )
);

if(isset($_POST['submit'])){
    $nama = $_POST['nama_mahasiswa'];
    $nim = $_POST['nim'];
    $alamat = $_POST['alamat_mahasiswa'];
    $id_prodi = $_POST['id_prodi'];

    mysqli_query($koneksi,
    "UPDATE profile_mahasiswa SET 
        nama_mahasiswa='$nama',
        nim='$nim',
        alamat_mahasiswa='$alamat',
        id_prodi='$id_prodi'
     WHERE id_profile=$id");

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

<h3>Edit Profil Mahasiswa</h3>

<form method="POST">

    <label>Pilih Prodi</label>
    <select name="id_prodi" class="form-control mb-2">
        <?php
        $sql = "
            SELECT * FROM prodi
            
        ";
        $prodi = mysqli_query($koneksi, $sql);

        while($p = mysqli_fetch_assoc($prodi)){
            $selected = ($p['id_prodi'] == $data['id_prodi']) ? "selected" : "";
            echo "<option value='$p[id_prodi]' $selected>$p[nama_prodi]</option>";
        }
        ?>
    </select>

    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control mb-2"
           value="<?= $data['nama_mahasiswa'] ?>">

    <label>NIM</label>
    <input type="text" name="nim" class="form-control mb-2"
           value="<?= $data['nim'] ?>">

    <label>Alamat</label>
    <textarea name="alamat_mahasiswa" class="form-control mb-2"><?= $data['alamat_mahasiswa'] ?></textarea>

    <button class="btn btn-warning" name="submit">Update</button>

</form>

</body>
</html>
