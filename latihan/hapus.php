<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data');document.location='index.php';</script>";
    }
}
?>
