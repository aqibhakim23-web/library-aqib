<?php
include '../koneksi.php';

$id=$_GET['id'];
mysqli_query($koneksi,"UPDATE peminjaman SET status='dikembalikan' WHERE id=$id");

header("Location: dashboard.php");
?>