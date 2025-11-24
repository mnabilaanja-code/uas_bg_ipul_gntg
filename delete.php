<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM kampus WHERE id_kampus=$id");

header("Location: index.php");
?>
