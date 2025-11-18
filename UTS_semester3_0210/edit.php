<?php
include "config.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nama = $_POST['nama_produk'];
    $desk = $_POST['deskripsi'];
    $kat  = $_POST['kategori'];
    $tgl  = $_POST['tanggal'];

    $file = $row['file_upload'];

    if ($_FILES['file_upload']['name'] != "") {
        $tmp = $_FILES['file_upload']['tmp_name'];
        $ext = pathinfo($_FILES['file_upload']['name'], PATHINFO_EXTENSION);
        $file = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($tmp, "uploads/" . $file);
    }

    mysqli_query($koneksi, "UPDATE produk SET 
        nama_produk='$nama',
        deskripsi='$desk',
        kategori='$kat',
        tanggal='$tgl',
        file_upload='$file'
    WHERE id=$id");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Produk</title></head>
<body>

<h2>Edit Produk Multimedia</h2>

<form method="POST" enctype="multipart/form-data">
    Nama Produk:<br>
    <input type="text" name="nama_produk" value="<?= $row['nama_produk'] ?>" required><br><br>

    Deskripsi:<br>
    <textarea name="deskripsi" required><?= $row['deskripsi'] ?></textarea><br><br>

    Kategori:<br>
    <input type="radio" name="kategori" value="Film" <?= ($row['kategori']=="Film")?"checked":"" ?>> Film
    <input type="radio" name="kategori" value="Fotografi" <?= ($row['kategori']=="Fotografi")?"checked":"" ?>> Fotografi<br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>" required><br><br>

    Upload Poster Baru:<br>
    <input type="file" name="file_upload" accept="image/*"><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
