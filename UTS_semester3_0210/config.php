<?php
$koneksi = mysqli_connect("localhost", "root", "", "database_0210");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
