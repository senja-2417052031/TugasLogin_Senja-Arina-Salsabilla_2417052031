<?php
// Koneksi ke database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tugas_login";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>