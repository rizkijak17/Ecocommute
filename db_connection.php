<?php
$host = 'localhost';
$db = 'tukarpoin_db';
$user = 'root';  // Ganti dengan user MySQL yang Anda buat
$pass = 'P@ssw0rd';  // Ganti dengan password MySQL yang sesuai

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
