<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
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

try {
    $query = "SELECT id, ten_cho_o, thanh_pho, gia_ngay_thuong, anh_bia
              FROM cho_o
              WHERE trang_thai = 'san_sang'
              ORDER BY id DESC
              LIMIT 3";
    $stmt = $db->prepare($query);
    $stmt->execute();

    jsonResponse(200, ["success" => true, "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tải danh sách nổi bật"]);
}
?>
