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

$choOId = (int) ($_GET['id'] ?? 0);
if ($choOId <= 0) {
    jsonResponse(400, ["success" => false, "message" => "Thiếu ID chỗ ở"]);
}

try {
    $query = "SELECT
                id,
                ten_cho_o,
                loai_cho_o,
                dia_chi,
                thanh_pho,
                mo_ta,
                anh_bia,
                so_phong_ngu,
                so_phong_tam,
                suc_chua_toi_da,
                gia_ngay_thuong,
                gia_cuoi_tuan,
                so_dem_toi_thieu,
                giam_gia,
                trang_thai
              FROM cho_o
              WHERE id = :id
              LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $choOId, PDO::PARAM_INT);
    $stmt->execute();

    $choO = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$choO) {
        jsonResponse(404, ["success" => false, "message" => "Không tìm thấy chỗ ở"]);
    }

    jsonResponse(200, ["success" => true, "data" => $choO]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tải chi tiết chỗ ở"]);
}
?>
