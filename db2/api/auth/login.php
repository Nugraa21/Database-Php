<?php
$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['error' => 'Username and password required']);
    exit;
}

$stmt = $mysqli->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Simple token (untuk PoC; gunakan JWT di produksi)
    $token = bin2hex(random_bytes(16));
    echo json_encode(['success' => true, 'user' => $user, 'token' => $token]);
} else {
    echo json_encode(['error' => 'Invalid credentials']);
}
$stmt->close();
?>