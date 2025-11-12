<?php
include 'koneksi.php';

// pastikan parameter id ada di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan');document.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// ambil data berdasarkan id
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');document.location='index.php';</script>";
    exit;
}

// proses update data saat tombol ditekan
if (isset($_POST['update'])) {
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    $update = mysqli_query($conn, "UPDATE barang 
        SET kode_barang='$kode', nama_barang='$nama', harga_barang='$harga'
        WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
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

<h2>Edit Data Barang</h2>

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
