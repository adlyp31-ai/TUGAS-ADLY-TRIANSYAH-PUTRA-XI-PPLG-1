<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kode  = $_POST['kode'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    $query = mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, harga_barang) 
                                  VALUES ('$kode', '$nama', '$harga')");

    if ($query) {
        echo "<script>alert('Data berhasil disimpan');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Barang</h2>

<form method="post" action="">
  <table>
    <tr>
      <td>Kode Barang</td>
      <td><input type="text" name="kode" required></td>
    </tr>
    <tr>
      <td>Nama Barang</td>
      <td><textarea name="nama" rows="2" required></textarea></td>
    </tr>
    <tr>
      <td>Harga Barang</td>
      <td><input type="number" name="harga" required></td>
    </tr>
    <tr>
      <td colspan="2" class="tombol">
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>
      </td>
    </tr>
  </table>
</form>

</body>
</html>
