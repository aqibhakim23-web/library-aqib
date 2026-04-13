<?php
include '../koneksi.php';
?>

<h2>Data Peminjaman</h2>

<table border="1">
<tr>
<th>User</th><th>Buku</th><th>Status</th>
</tr>
<link rel="stylesheet" href="../style.css">

<?php
$data=mysqli_query($koneksi,"
SELECT users.username,buku.judul,peminjaman.status 
FROM peminjaman
JOIN users ON peminjaman.user_id=users.id
JOIN buku ON peminjaman.buku_id=buku.id
");

while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?= $d['username'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>