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
    $query = "SELECT
                dp.id,
                dp.ma_dat_phong,
                dp.cho_o_id,
                dp.ngay_nhan_phong,
                dp.ngay_tra_phong,
                dp.tong_tien,
                dp.trang_thai,
                co.ten_cho_o,
                co.thanh_pho,
                co.dia_chi,
                co.anh_bia
              FROM dat_phong AS dp
              INNER JOIN cho_o AS co ON dp.cho_o_id = co.id
              WHERE dp.khach_hang_id = :id
              ORDER BY dp.ngay_tao DESC, dp.id DESC";
    $stmt = $db->prepare($query);
    $stmt->bindValue(":id", $khachHangId, PDO::PARAM_INT);
    $stmt->execute();

    jsonResponse(200, ["success" => true, "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tải danh sách đặt phòng"]);
}
?>
