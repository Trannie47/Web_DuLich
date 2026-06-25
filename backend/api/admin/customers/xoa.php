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

if(!$db) {

    echo json_encode([
        "success" => false,
        "message" => "Lỗi kết nối database"
    ]);

    exit;
}

$id = $_GET["id"] ?? 0;

$query = "

DELETE FROM nguoi_dung

WHERE id = :id

";

$stmt = $db->prepare($query);

$stmt->bindParam(
    ":id",
    $id
);

if($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Xóa khách hàng thành công"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Xóa thất bại"
    ]);
}