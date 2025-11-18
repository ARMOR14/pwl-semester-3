<?php
include "config.php";

if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true); // buat folder uploads jika belum ada
}

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_produk'];
    $desk = $_POST['deskripsi'];
    $kat  = $_POST['kategori'];
    $tgl  = $_POST['tanggal'];

    $file = $_FILES['file_upload']['name'];
    $tmp  = $_FILES['file_upload']['tmp_name'];
    
    if ($file != "") {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $newFile = time() . "_" . rand(1000,9999) . "." . $ext; // nama file unik
        move_uploaded_file($tmp, "uploads/" . $newFile);
    } else {
        $newFile = "";
    }

    mysqli_query($koneksi, "INSERT INTO produk VALUES (
        NULL, '$nama', '$desk', '$kat', '$tgl', '$newFile'
    )");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Produk</title></head>
<body>

<h2>Tambah Produk Multimedia</h2>

<form method="POST" enctype="multipart/form-data">
    Nama Produk:<br>
    <input type="text" name="nama_produk" required><br><br>

    Deskripsi:<br>
    <textarea name="deskripsi" required></textarea><br><br>

    Kategori:<br>
    <input type="radio" name="kategori" value="Film" required> Film
    <input type="radio" name="kategori" value="Fotografi" required> Fotografi<br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" required><br><br>

    Upload Poster:<br>
    <input type="file" name="file_upload" accept="image/*"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>
