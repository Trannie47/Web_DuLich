<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

include_once dirname(__DIR__, 2) . '/config/database.php';

function ownerJsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

function ownerGetDatabaseConnection(): PDO
{
    $database = new Database();
    $db = $database->getConnection();

    if (!$db) {
        ownerJsonResponse(503, [
            'success' => false,
            'message' => 'Khong the ket noi den co so du lieu'
        ]);
    }

    return $db;
}

function ownerRequireAuth(): int
{
    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
    $role = $_SESSION['vai_tro'] ?? '';

    if ($userId <= 0) {
        ownerJsonResponse(401, [
            'success' => false,
            'message' => 'Chua dang nhap'
        ]);
    }

    if ($role !== 'chu_nha') {
        ownerJsonResponse(403, [
            'success' => false,
            'message' => 'Ban khong co quyen truy cap khu vuc chu nha'
        ]);
    }

    return $userId;
}

function ownerGetJsonInput(): array
{
    static $jsonData = null;

    if ($jsonData !== null) {
        return $jsonData;
    }

    $rawInput = file_get_contents('php://input');
    $decoded = json_decode($rawInput, true);
    $jsonData = is_array($decoded) ? $decoded : [];

    return $jsonData;
}

function ownerGetRequestValue(string $key, $default = null)
{
    $jsonData = ownerGetJsonInput();
    return $_POST[$key] ?? $_GET[$key] ?? $jsonData[$key] ?? $default;
}

function ownerSanitizePagination(int $defaultLimit = 10): array
{
    $page = max(1, (int) ownerGetRequestValue('page', 1));
    $limit = max(1, min(50, (int) ownerGetRequestValue('limit', $defaultLimit)));
    $offset = ($page - 1) * $limit;

    return [
        'page' => $page,
        'limit' => $limit,
        'offset' => $offset
    ];
}

function ownerFormatRoomStatus(string $status): string
{
    $allowedStatuses = ['san_sang', 'da_dat', 'bao_tri', 'cho_duyet'];
    return in_array($status, $allowedStatuses, true) ? $status : 'cho_duyet';
}

function ownerFormatBookingStatus(string $status): string
{
    $allowedStatuses = ['cho_xac_nhan', 'da_xac_nhan', 'hoan_thanh', 'da_huy'];
    return in_array($status, $allowedStatuses, true) ? $status : 'cho_xac_nhan';
}
