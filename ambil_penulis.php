<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM penulis ORDER BY id DESC");
?>

<table border="1" cellpadding="10">
<tr>
    <th>Foto</th>
    <th>Nama</th>
    <th>Username</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><img src="uploads_penulis/<?= $row['foto']; ?>" width="50"></td>
    <td><?= htmlspecialchars($row['nama_depan'] . ' ' . $row['nama_belakang']); ?></td>
    <td><?= htmlspecialchars($row['user_name']); ?></td>
</tr>
<?php } ?>
</table>