<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<?php include '../header.php'; ?>

<h2>Data Profile Mahasiswa</h2>

<a href="create.php" class="btn btn-primary mb-3">Tambah Profil</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Mahasiswa</th>
        <th>NIM</th>
        <th>Prodi</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    $query = mysqli_query($koneksi, 
        "SELECT profile_mahasiswa.*, prodi.nama_prodi 
         FROM profile_mahasiswa
         JOIN prodi ON profile_mahasiswa.id_prodi = prodi.id_prodi"
    );

    while($d = mysqli_fetch_assoc($query)){
        echo "
        <tr>
            <td>$d[id_profile]</td>
            <td>$d[nama_mahasiswa]</td>
            <td>$d[nim]</td>
            <td>$d[nama_prodi]</td>
            <td>$d[alamat_mahasiswa]</td>
            <td>
                <a href='update.php?id=$d[id_profile]' class='btn btn-warning btn-sm'>Edit</a>
                <a href='delete.php?id=$d[id_profile]' class='btn btn-danger btn-sm'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>
