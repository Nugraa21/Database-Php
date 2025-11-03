<?php
$host = 'localhost';
$db   = 'absensi_guru';
$user = 'root';
$pass = '';  // Sesuaikan
$port = 3306;

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_errno) {
    die(json_encode(['error' => 'Koneksi gagal: ' . $mysqli->connect_error]));
}
$mysqli->set_charset("utf8mb4");
?>