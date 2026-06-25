<?php

header("Content-Type: application/json");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(
    empty($data->ten_tien_nghi)
) {

    echo json_encode([

        "success" => false,
        "message" => "Nhập tên tiện nghi"

    ]);

    exit;
}

$query = "

INSERT INTO tien_nghi
(
    ten_tien_nghi,
    bieu_tuong
)

VALUES
(
    :ten_tien_nghi,
    :bieu_tuong
)

";

$stmt = $db->prepare($query);

$stmt->bindParam(
    ":ten_tien_nghi",
    $data->ten_tien_nghi
);

$stmt->bindParam(
    ":bieu_tuong",
    $data->bieu_tuong
);

if($stmt->execute()) {

    echo json_encode([

        "success" => true,
        "message" => "Thêm thành công"

    ]);

} else {

    echo json_encode([

        "success" => false,
        "message" => "Lỗi thêm"

    ]);

}