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

include_once '../../config/database.php';

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    jsonResponse(503, ["success" => false, "message" => "Không thể kết nối đến cơ sở dữ liệu"]);
}

$khachHangId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
if ($khachHangId <= 0) {
    jsonResponse(401, ["success" => false, "message" => "Chưa đăng nhập"]);
}

try {
    $query = "SELECT trang_thai, COUNT(id) AS so_luong
              FROM dat_phong
              WHERE khach_hang_id = :id
              GROUP BY trang_thai";
    $stmt = $db->prepare($query);
    $stmt->bindValue(":id", $khachHangId, PDO::PARAM_INT);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $data = [
        "tong_dat_phong" => array_sum(array_map('intval', array_values($results))),
        "da_xac_nhan" => (int) ($results['da_xac_nhan'] ?? 0),
        "cho_xac_nhan" => (int) ($results['cho_xac_nhan'] ?? 0),
        "hoan_thanh" => (int) ($results['hoan_thanh'] ?? 0)
    ];

    jsonResponse(200, ["success" => true, "data" => $data]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tải thống kê"]);
}
?>
