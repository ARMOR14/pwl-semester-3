<?php
include "config.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);
if($row['file_upload'] && file_exists("uploads/".$row['file_upload'])) {
    unlink("uploads/".$row['file_upload']);
}

mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
header("Location: index.php");
?>
