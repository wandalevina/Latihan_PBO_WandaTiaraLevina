<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_latihan_pbo_trpl1b_wandatiaralevina";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>