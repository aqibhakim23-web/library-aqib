<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Registrasi User</h2>

<form action="proses_register.php" method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>

    <button type="submit">Daftar</button>
</form>

<a href="login.php" class="back">Kembali ke Login</a>
</div>
proses_register.php
<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

// simpan ke database
mysqli_query($koneksi,"INSERT INTO users(username,password,role) 
VALUES('$username','$password','$role')");

// redirect ke login
header("Location: login.php");
?>

