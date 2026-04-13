<?php include '../koneksi.php'; ?>

<form method="POST">
Judul <input type="text" name="judul"><br>
Stok <input type="number" name="stok"><br>
<button name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
mysqli_query($koneksi,"INSERT INTO buku(judul,stok) VALUES('$_POST[judul]','$_POST[stok]')");
header("Location: buku.php");

}
?>