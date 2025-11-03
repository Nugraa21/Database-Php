<?php

header('Content-Type: application/json');

$SERVER_HOST = "localhost";
$DATABASE_USER = "root";
$DATABASE_PASSWORD = ""; // Kosongkan jika default XAMPP
$DATABASE_NAME = "nugra21";

// Buat koneksi
$conn = new mysqli($SERVER_HOST, $DATABASE_USER, $DATABASE_PASSWORD, $DATABASE_NAME);

// Cek koneksi
if ($conn->connect_error) {
    // Jika koneksi gagal, kirim response error sebagai JSON
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi Database Gagal: ' . $conn->connect_error
    ]);
    exit(); // Hentikan eksekusi script
}

// Fungsi helper untuk kirim response JSON
function sendResponse($success, $message, $data = null) {
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}
?>