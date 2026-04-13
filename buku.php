<?php
include '../koneksi.php';
?>


<h2>Data Buku</h2>
<a href="tambah_buku.php">+ Tambah</a>
<link rel="stylesheet" href="../style.css">

<table border="1">
<tr>
<th>No</th><th>Judul</th><th>Stok</th><th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($koneksi,"SELECT * FROM buku");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['stok'] ?></td>
<td>
<a href="edit_buku.php?id=<?= $d['id'] ?>">Edit</a>
<a href="hapus_buku.php?id=<?= $d['id'] ?>">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php">
    Kembali</a>