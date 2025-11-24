<?php
$koneksi = mysqli_connect("localhost","root","","uas_bg_ipul_gtng");


if(!$koneksi){
    die("Koneksi gagal: ".mysqli_connect_error());
}

$base_url = "http://localhost/uas_bg_ipul_gntg";
?>
