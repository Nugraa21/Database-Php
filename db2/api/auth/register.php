<?php
$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$name = $data['name'] ?? '';
$role = $data['role'] ?? 'guru';  // Default guru
$type = $data['type'] ?? 'non_pns';
$nip = $data['nip'] ?? null;
$npwp = $data['npwp'] ?? null;

if (empty($username) || empty($password) || empty($name)) {
    echo json_encode(['error' => 'Required fields missing']);
    exit;
}

// Check if username exists
$stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['error' => 'Username taken']);
    exit;
}
$stmt->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO users (username, password, name, role, type, nip, npwp) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sssssss', $username, $hashedPassword, $name, $role, $type, $nip, $npwp);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registered successfully']);
} else {
    echo json_encode(['error' => 'Registration failed']);
}
$stmt->close();
?>