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

$data =
json_decode(file_get_contents("php://input"));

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



$checkQuery = "

SELECT id

FROM nguoi_dung

WHERE email = :email

";

$checkStmt = $db->prepare($checkQuery);

$checkStmt->bindParam(
    ":email",
    $data->email
);

$checkStmt->execute();



if($checkStmt->rowCount() > 0) {

    echo json_encode([
        "success" => false,
        "message" => "Email đã tồn tại"
    ]);

    exit;
}



$query = "

INSERT INTO nguoi_dung
(
    ho_ten,
    email,
    mat_khau,
    so_dien_thoai,
    vai_tro,
    trang_thai
)

VALUES
(
    :ho_ten,
    :email,
    '123456',
    :so_dien_thoai,
    'khach_hang',
    1
)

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

if($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Thêm khách hàng thành công"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Lỗi thêm dữ liệu"
    ]);
}