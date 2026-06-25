<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
header("Content-Type: application/json; charset=UTF-8");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

$query = "

SELECT
    id,
    ho_ten,
    email,
    so_dien_thoai,
    trang_thai,
    ngay_tao


FROM nguoi_dung

WHERE vai_tro = 'khach_hang'

ORDER BY id DESC

";

$stmt = $db->prepare($query);

$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $data
]);