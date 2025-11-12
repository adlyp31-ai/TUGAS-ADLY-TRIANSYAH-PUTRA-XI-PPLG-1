<?php
$servername = "localhost";
$username = "root"; // default XAMPP
$password = "";     // default XAMPP kosong
$database = "db_barang1"; // harus sama dengan nama database yang kamu buat

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
