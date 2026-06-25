<?php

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

if($id <= 0) {

    echo json_encode([
        "success" => false,
        "message" => "ID không hợp lệ"
    ]);

    exit;
}

$query = "

DELETE FROM nguoi_dung

WHERE id = :id

";

$stmt = $db->prepare($query);

$stmt->bindParam(
    ":id",
    $id,
    PDO::PARAM_INT
);

if($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Xóa chủ nhà thành công"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Xóa thất bại"
    ]);
}
?>