<?php 
session_start();
include "config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard CRUD</title>
</head>
<body>
<h2>Dashboard Produk Multimedia</h2>

<a href="tambah.php">Tambah Produk</a> | 
<a href="logout.php">Logout</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Tanggal</th>
        <th>Poster</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama_produk'] ?></td>
        <td><?= $row['kategori'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td>
            <?php if ($row['file_upload']) { ?>
                <a href="uploads/<?= $row['file_upload'] ?>" target="_blank">Lihat</a>
            <?php } ?>
        </td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>
</body>
</html>
