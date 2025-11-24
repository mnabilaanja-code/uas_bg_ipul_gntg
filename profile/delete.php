<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM profile_mahasiswa WHERE id_profile=$id");

header("Location: index.php");
?>
