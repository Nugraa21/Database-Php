<?php
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    // Create attendance
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $data['user_id'];
    $date = date('Y-m-d');
    $type = $data['type'];
    $time = date('H:i:s');
    $latitude = $data['latitude'];
    $longitude = $data['longitude'];
    $distance_m = $data['distance_m'];
    $status = 'pending';

    // Handle photo upload
    if (isset($_FILES['photo'])) {
        $photo_path = 'uploads/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], '../' . $photo_path);
    } else {
        $photo_path = null;
    }

    $stmt = $mysqli->prepare("INSERT INTO attendance (user_id, date, type, time, photo_path, latitude, longitude, distance_m, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('issssddds', $user_id, $date, $type, $time, $photo_path, $latitude, $longitude, $distance_m, $status);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => $stmt->error]);
    }
} elseif ($method == 'GET') {
    // Get pending or by user
    $status = $_GET['status'] ?? null;
    $user_id = $_GET['user_id'] ?? null;
    $query = "SELECT a.*, u.name FROM attendance a JOIN users u ON a.user_id = u.id";
    $where = [];
    if ($status) $where[] = "a.status = '$status'";
    if ($user_id) $where[] = "a.user_id = $user_id";
    if (!empty($where)) $query .= " WHERE " . implode(' AND ', $where);
    $result = $mysqli->query($query);
    $attendances = [];
    while ($row = $result->fetch_assoc()) {
        $attendances[] = $row;
    }
    echo json_encode($attendances);
} elseif ($method == 'PUT') {
    // Validate
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    $status = $data['status'];
    $admin_comment = $data['admin_comment'] ?? null;
    $validated_by = $data['validated_by'];

    $stmt = $mysqli->prepare("UPDATE attendance SET status = ?, admin_comment = ?, validated_by = ? WHERE id = ?");
    $stmt->bind_param('ssii', $status, $admin_comment, $validated_by, $id);
    $stmt->execute();
    echo json_encode(['success' => true]);
}
?>