<?php
include 'koneksi.php';
$id = $_GET['id'];

$edit = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$data = mysqli_fetch_assoc($edit);

if (isset($_POST['update'])) {
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    $query = mysqli_query($conn, "UPDATE barang 
                                  SET kode_barang='$kode', nama_barang='$nama', harga_barang='$harga' 
                                  WHERE id='$id'");

    if ($query) {
        echo "<script>alert('Data berhasil diupdate');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Barang</h2>

<form method="post" action="">
  <table>
    <tr>
      <td>Kode Barang</td>
      <td><input type="text" name="kode" value="<?= $data['kode_barang']; ?>" required></td>
    </tr>
    <tr>
      <td>Nama Barang</td>
      <td><textarea name="nama" rows="2" required><?= $data['nama_barang']; ?></textarea></td>
    </tr>
    <tr>
      <td>Harga Barang</td>
      <td><input type="number" name="harga" value="<?= $data['harga_barang']; ?>" required></td>
    </tr>
    <tr>
      <td colspan="2" class="tombol">
        <button type="submit" name="update">Update</button>
        <a href="index.php" class="btn">Kembali</a>
      </td>
    </tr>
  </table>
</form>

</body>
</html>
