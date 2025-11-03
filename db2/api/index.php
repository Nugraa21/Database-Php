<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');  // Untuk Flutter cross-origin
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);

// Routing sederhana
if (isset($uri[2])) {
    $endpoint = $uri[2];
    require_once 'db_connect.php';
    
    switch ($endpoint) {
        case 'login':
            require 'auth/login.php';
            break;
        case 'register':
            require 'auth/register.php';
            break;
        case 'users':
            require 'users/users.php';
            break;
        case 'attendance':
            require 'attendance/attendance.php';
            break;
        case 'settings':
            require 'settings/settings.php';
            break;
        case 'export':
            require 'export/export.php';
            break;
        default:
            echo json_encode(['error' => 'Endpoint not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}