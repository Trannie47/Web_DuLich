<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'ho_ten' => $_SESSION['ho_ten'] ?? 'User',
        'user' => [
            'id' => (int) $_SESSION['user_id'],
            'ho_ten' => $_SESSION['ho_ten'] ?? 'User',
            'email' => $_SESSION['email'] ?? '',
            'vai_tro' => $_SESSION['vai_tro'] ?? ''
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

echo json_encode([
    'logged_in' => false
], JSON_UNESCAPED_UNICODE);
?>
