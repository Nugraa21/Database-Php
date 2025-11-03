<?php
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $key = $_GET['key'] ?? null;
    if ($key) {
        $stmt = $mysqli->prepare("SELECT value FROM settings WHERE `key` = ?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        echo json_encode($result ? $result['value'] : null);
    } else {
        $result = $mysqli->query("SELECT * FROM settings");
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }
        echo json_encode($settings);
    }
} elseif ($method == 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $key = $data['key'];
    $value = $data['value'];
    $stmt = $mysqli->prepare("UPDATE settings SET `value` = ? WHERE `key` = ?");
    $stmt->bind_param('ss', $value, $key);
    $stmt->execute();
    echo json_encode(['success' => true]);
}
?>