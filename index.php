<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<?php include 'header.php'; ?>

<h2>Data Kampus</h2>
<a href="create.php" class="btn btn-primary">Tambah Kampus</a>

<table class="table table-bordered mt-3">
    <tr>
        <th>ID</th><th>Nama Kampus</th><th>Alamat</th><th>Aksi</th>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM kampus");
    while($row = mysqli_fetch_assoc($query)){
        echo "
        <tr>
            <td>$row[id_kampus]</td>
            <td>$row[nama_kampus]</td>
            <td>$row[alamat]</td>
            <td>
                <a href='update.php?id=$row[id_kampus]' class='btn btn-warning btn-sm'>Edit</a>
                <a href='delete.php?id=$row[id_kampus]' class='btn btn-danger btn-sm'>Hapus</a>
            </td>
        </tr>
        ";
    }
    ?>
</table>
</body>
</html>
