<?php
include 'koneksi.php';

// Baca data JSON mentah dari body request (Flutter akan kirim sbg JSON)
$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['username']) || empty($input['password'])) {
    sendResponse(false, "Username dan password tidak boleh kosong.");
}

$username = $input['username'];
$password = $input['password'];

// Siapkan statement untuk mencegah SQL Injection
$stmt = $conn->prepare("SELECT id, username, name, role, type, nip, npwp FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User ditemukan
    $user = $result->fetch_assoc();

    // Verifikasi password (saat ini plaintext)
    // NOTE: Ganti ini dengan password_verify() jika Anda sudah pakai hash
    $stmt_pass = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt_pass->bind_param("i", $user['id']);
    $stmt_pass->execute();
    $result_pass = $stmt_pass->get_result();
    $db_password = $result_pass->fetch_assoc()['password'];


    if ($password == $db_password) {
        // Login Berhasil
        sendResponse(true, "Login berhasil.", $user);
    } else {
        // Password Salah
        sendResponse(false, "Password salah.");
    }

    $stmt_pass->close();

} else {
    // User tidak ditemukan
    sendResponse(false, "Username tidak ditemukan.");
}

$stmt->close();
$conn->close();
?>