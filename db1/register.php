<?php
include 'koneksi.php';

// Baca data JSON mentah dari body request
$input = json_decode(file_get_contents('php://input'), true);

// Validasi input dasar
if (empty($input['username']) || empty($input['password']) || empty($input['name'])) {
    sendResponse(false, "Username, password, dan nama tidak boleh kosong.");
}

$username = $input['username'];
$password = $input['password']; // NOTE: Simpan plaintext untuk POC.
$name = $input['name'];

// --- PERINGATAN KEAMANAN ---
// Di aplikasi produksi, JANGAN simpan password plaintext.
// Ganti baris di atas dengan:
// $password = password_hash($input['password'], PASSWORD_BCRYPT);
// --------------------------

// Set data opsional (PNS/Non-PNS)
$role = 'guru'; // Semua yang register otomatis jadi 'guru'
$type = $input['type'] ?? 'non_pns'; // Default 'non_pns' jika tidak dikirim
$nip = $input['nip'] ?? null;
$npwp = $input['npwp'] ?? null;

// 1. Cek apakah username sudah ada
$stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    // Username sudah terpakai
    sendResponse(false, "Username '$username' sudah terpakai. Silakan ganti.");
} else {
    // 2. Jika aman, masukkan user baru
    $stmt_insert = $conn->prepare(
        "INSERT INTO users (username, password, name, role, type, nip, npwp) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt_insert->bind_param(
        "sssssss", // s = string
        $username,
        $password, // Simpan $password (hasil hash) di produksi
        $name,
        $role,
        $type,
        $nip,
        $npwp
    );

    if ($stmt_insert->execute()) {
        // Registrasi berhasil
        sendResponse(true, "Registrasi berhasil. Silakan login.");
    } else {
        // Gagal insert
        sendResponse(false, "Registrasi gagal: " . $stmt_insert->error);
    }
    
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();
?>