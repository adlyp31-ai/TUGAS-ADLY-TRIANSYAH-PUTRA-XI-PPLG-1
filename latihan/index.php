<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="tambah.php" class="btn">+ Tambah Barang</a>
<br><br>

<table border="1" class="data">
  <tr>
    <th>No</th>
    <th>Kode Barang</th>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Aksi</th>
  </tr>

  <?php
  $no = 1;
  $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
  while ($row = mysqli_fetch_assoc($query)) {
  ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($row['kode_barang']); ?></td>
    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
    <td><?= number_format($row['harga_barang'], 0, ',', '.'); ?></td>
    <td>
      <a href="edit.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
      <a href="hapus.php?id=<?= $row['id']; ?>" class="btn" onclick="return confirm('Yakin hapus data?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
