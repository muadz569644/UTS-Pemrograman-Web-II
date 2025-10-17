<?php
$host = "localhost";   // sesuaikan
$user = "root";        // sesuaikan
$pass = "";            // sesuaikan
$db   = "mahasiswa"; // nama database

$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
