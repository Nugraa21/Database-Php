<?php
// Assume auth token check (PoC: skip for now; tambah di produksi)

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Get all users or by id
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $mysqli->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        echo json_encode($result ?: ['error' => 'User not found']);
    } else {
        $result = $mysqli->query("SELECT * FROM users");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
    }
} elseif ($method == 'POST') {
    // Create user (mirip register, tapi untuk admin)
    $data = json_decode(file_get_contents('php://input'), true);
    // ... similar to register.php
    // Implementasi mirip, skip detail untuk breviti
} elseif ($method == 'PUT') {
    // Update user (e.g., reset password)
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $newPassword = $data['new_password'] ?? null;
    if ($newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hashed, $id);
        $stmt->execute();
        echo json_encode(['success' => true]);
    }
    // Tambah field lain jika perlu
} elseif ($method == 'DELETE') {
    $id = $_GET['id'] ?? 0;
    $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
}
?>