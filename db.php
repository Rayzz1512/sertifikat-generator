<?php
$host = 'localhost';
$user = 'root';   // Username default di XAMPP
$password = '';   // Password kosong (jika belum diubah)
$dbname = 'dbsertifikat';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
