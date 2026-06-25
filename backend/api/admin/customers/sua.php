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

$data = json_decode(file_get_contents("php://input"));

if(
    empty($data->ho_ten) ||
    empty($data->email)
) {

    echo json_encode([
        "success" => false,
        "message" => "Vui lòng nhập đầy đủ dữ liệu"
    ]);

    exit;
}

$query = "

UPDATE nguoi_dung

SET

    ho_ten = :ho_ten,
    email = :email,
    so_dien_thoai = :so_dien_thoai,
    trang_thai = :trang_thai

WHERE id = :id

";

$stmt = $db->prepare($query);

$stmt->bindParam(
    ":ho_ten",
    $data->ho_ten
);

$stmt->bindParam(
    ":email",
    $data->email
);

$stmt->bindParam(
    ":so_dien_thoai",
    $data->so_dien_thoai
);

$stmt->bindParam(
    ":trang_thai",
    $data->trang_thai
);

$stmt->bindParam(
    ":id",
    $id
);

if($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Cập nhật thành công"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Cập nhật thất bại"
    ]);
}