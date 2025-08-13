<?php
// db.php - mysqli connection using root with empty password (Laragon/XAMPP default)
date_default_timezone_set('Asia/Jakarta');

$host = '127.0.0.1';
$user = 'root';
$pass = ''; // empty password
$dbname = 'presensi_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
// set charset
$conn->set_charset('utf8mb4');
?>
