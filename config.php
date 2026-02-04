<?php
// config.php - Koneksi ke database
// HAPUS session_start() dari sini!

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_perpustakaan';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>