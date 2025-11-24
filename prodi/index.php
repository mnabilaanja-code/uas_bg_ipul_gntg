<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<?php include '../header.php'; ?>

<h2>Data Prodi</h2>

<a href="create.php" class="btn btn-primary mb-3">Tambah Prodi</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Prodi</th>
        <th>Kampus</th>
        <th>Aksi</th>
    </tr>

    <?php
    $sql = "
        SELECT prodi.*, kampus.nama_kampus 
        FROM prodi 
        JOIN kampus ON prodi.id_kampus = kampus.id_kampus
    ";
    $query = mysqli_query($koneksi, $sql);

    while($d = mysqli_fetch_assoc($query)) {
        echo "
        <tr>
            <td>$d[id_prodi]</td>
            <td>$d[nama_prodi]</td>
            <td>$d[nama_kampus]</td>
            <td>
                <a href='update.php?id=$d[id_prodi]' class='btn btn-warning btn-sm'>Edit</a>
                <a href='delete.php?id=$d[id_prodi]' class='btn btn-danger btn-sm'>Hapus</a>
            </td>
        </tr>
        ";
    }
    ?>
</table>

</body>
</html>
