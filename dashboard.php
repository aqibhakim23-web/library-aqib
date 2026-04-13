<?php
session_start();

// cek apakah sudah login
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}

// cek role harus user
if ($_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}
?>

<h2>Dashboard User</h2>
<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
<link rel="stylesheet" href="../style.css">

<a href="pinjam.php">Pinjam Buku</a><br><br>
<a href="../logout.php">Logout</a>