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

$thanhPho = trim($_GET['thanh_pho'] ?? '');
$soKhach = (int) ($_GET['so_khach'] ?? 1);

try {
    $query = "SELECT
                id,
                ten_cho_o,
                loai_cho_o,
                dia_chi,
                thanh_pho,
                anh_bia,
                gia_ngay_thuong,
                suc_chua_toi_da,
                trang_thai
              FROM cho_o
              WHERE trang_thai = 'san_sang'
                AND suc_chua_toi_da >= :so_khach";

    if ($thanhPho !== '') {
        $query .= " AND thanh_pho LIKE :thanh_pho";
    }

    $query .= " ORDER BY gia_ngay_thuong ASC, id DESC";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':so_khach', max(1, $soKhach), PDO::PARAM_INT);

    if ($thanhPho !== '') {
        $stmt->bindValue(':thanh_pho', '%' . $thanhPho . '%', PDO::PARAM_STR);
    }

    $stmt->execute();
    jsonResponse(200, ["success" => true, "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $exception) {
    jsonResponse(500, ["success" => false, "message" => "Lỗi tìm kiếm chỗ ở"]);
}
?>
