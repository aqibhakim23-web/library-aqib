<?php
session_start();
include '../koneksi.php';

$user = $_SESSION['username'];
$u = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM users WHERE username='$user'"));
?>
<link rel="stylesheet" href="../style.css">

<form method="POST">
<select name="buku">
<?php
$data=mysqli_query($koneksi,"SELECT * FROM buku");
while($b=mysqli_fetch_array($data)){
echo "<option value='$b[id]'>$b[judul]</option>";
}
?>
</select>
<button name="pinjam">Pinjam</button>
</form>

<?php
if(isset($_POST['pinjam'])){
mysqli_query($koneksi,"INSERT INTO peminjaman(user_id,buku_id,tanggal_pinjam,status)
VALUES('$u[id]','$_POST[buku]',NOW(),'dipinjam')");
echo "Berhasil pinjam!";
}

?>
<a href="dashboard.php" class="back">Kembali</a>