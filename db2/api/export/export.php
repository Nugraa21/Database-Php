<?php
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$query = "SELECT a.*, u.name, u.username FROM attendance a JOIN users u ON a.user_id = u.id WHERE a.date BETWEEN ? AND ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

$csv = fopen('php://output', 'w');
fputcsv($csv, ['ID', 'User Name', 'Date', 'Type', 'Time', 'Status', 'Distance', 'Comment']);

// Stats simple
$stats = [];
while ($row = $result->fetch_assoc()) {
    fputcsv($csv, [$row['id'], $row['name'], $row['date'], $row['type'], $row['time'], $row['status'], $row['distance_m'], $row['admin_comment']]);
    $user_id = $row['user_id'];
    if (!isset($stats[$user_id])) $stats[$user_id] = ['hadir' => 0, 'absen' => 0];
    if ($row['status'] == 'validated') $stats[$user_id]['hadir']++;
    if ($row['status'] == 'rejected') $stats[$user_id]['absen']++;
}

// Tambah stats ke CSV
fputcsv($csv, []);
fputcsv($csv, ['User ID', 'Hadir', 'Absen']);
foreach ($stats as $user_id => $stat) {
    fputcsv($csv, [$user_id, $stat['hadir'], $stat['absen']]);
}

fclose($csv);
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="rekap.csv"');
?>