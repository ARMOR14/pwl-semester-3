<?php 
session_start();
include "config.php";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['username'] = $user;
        header("Location: index.php");
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Multimedia CRUD</title>
</head>
<body>

<h2>Halaman Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php if (!empty($error)) echo "<p>$error</p>"; ?>

<p style="margin-top:40px; font-size:12px;">
Nama: Ambara Arung Kamora<br>
NIM: 24.62.0210<br>
Kelas: 24 BCIS 01
</p>

</body>
</html>
