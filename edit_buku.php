<?php
include '../koneksi.php';
$id=$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM buku WHERE id=$id"));
?>

<form method="POST">
<input type="text" name="judul" value="<?= $data['judul'] ?>"><br>
<input type="number" name="stok" value="<?= $data['stok'] ?>"><br>
<button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
mysqli_query($koneksi,"UPDATE buku SET judul='$_POST[judul]',stok='$_POST[stok]' WHERE id=$id");
header("Location: buku.php");
}
?>