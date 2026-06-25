<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
header('Content-Type: application/json; charset=utf-8');

include_once './config/database.php';

$database = new Database();

$db = $database->getConnection();

if (!$db) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi kết nối database'
    ]);
    exit;
}

$query = "
SELECT
    dp.id,
    dp.ma_dat_phong,
    dp.ngay_nhan_phong,
    dp.ngay_tra_phong,
    dp.so_khach,
    dp.so_dem,
    dp.tong_tien,
    dp.trang_thai,
    dp.ghi_chu,
    nd.ho_ten,
dp.khach_hang_id,
dp.cho_o_id,
    co.ten_cho_o,
    co.thanh_pho

FROM dat_phong dp

JOIN nguoi_dung nd
ON dp.khach_hang_id = nd.id

JOIN cho_o co
ON dp.cho_o_id = co.id

ORDER BY dp.id DESC
";

$stmt = $db->prepare($query);

$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $data
]);
