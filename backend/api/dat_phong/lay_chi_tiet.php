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

$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);
if (!is_array($jsonData)) {
    $jsonData = [];
}

$bookingId = (int) ($_GET['id'] ?? $_POST['id'] ?? $jsonData['id'] ?? 0);
$maDatPhong = trim($_GET['ma_dat_phong'] ?? $_POST['ma_dat_phong'] ?? $jsonData['ma_dat_phong'] ?? '');

if ($bookingId <= 0 && $maDatPhong === '') {
    jsonResponse(400, ["success" => false, "message" => "Thiếu mã hoặc ID đặt phòng"]);
}

try {
    $query = "SELECT
                dp.id,
                dp.ma_dat_phong,
                dp.khach_hang_id,
                dp.cho_o_id,
                dp.ngay_nhan_phong,
                dp.ngay_tra_phong,
                dp.so_khach,
                dp.so_dem,
                dp.tong_tien,
                dp.ghi_chu,
                dp.trang_thai,
                co.ten_cho_o,
                co.thanh_pho,
                co.dia_chi,
                co.anh_bia
              FROM dat_phong AS dp
              INNER JOIN cho_o AS co ON dp.cho_o_id = co.id
              WHERE dp.khach_hang_id = :khach_hang_id";

    if ($bookingId > 0) {
        $query .= " AND dp.id = :id";
    } else {
        $query .= " AND dp.ma_dat_phong = :ma_dat_phong";
    }

    $query .= " LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':khach_hang_id', $khachHangId, PDO::PARAM_INT);

    if ($bookingId > 0) {
        $stmt->bindValue(':id', $bookingId, PDO::PARAM_INT);
    } else {
        $stmt->bindValue(':ma_dat_phong', $maDatPhong, PDO::PARAM_STR);
    }

    $stmt->execute();
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        jsonResponse(404, ["success" => false, "message" => "Không tìm thấy chi tiết đặt phòng"]);
    }

    jsonResponse(200, ["success" => true, "data" => $booking]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tải chi tiết đặt phòng"]);
}
?>
