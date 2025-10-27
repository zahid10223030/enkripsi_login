<?php
$servername = "localhost"; // dari dashboard InfinityFree
$username = "root";              // username MySQL
$password = "";              // isi dengan password MySQL kamu di InfinityFree
$dbname = "if0_40260072_db_enkripsi";    // nama database di InfinityFree

// Membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
