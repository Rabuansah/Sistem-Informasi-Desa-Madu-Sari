<?php
$host = "localhost";
$user = "root";   // default Laragon/XAMPP
$pass = "";       // biasanya kosong
$db   = "desa_madusari";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
