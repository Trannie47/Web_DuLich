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

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    jsonResponse(401, [
        "success" => false,
        "message" => "Chưa đăng nhập"
    ]);
}

jsonResponse(200, [
    "success" => true,
    "user" => [
        "id" => (int) $_SESSION['user_id'],
        "ho_ten" => $_SESSION['ho_ten'] ?? '',
        "email" => $_SESSION['email'] ?? '',
        "vai_tro" => $_SESSION['vai_tro'] ?? ''
    ]
]);
?>
