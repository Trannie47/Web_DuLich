<?php

header("Content-Type: application/json; charset=UTF-8");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();



// lấy id
$id = $_GET["id"];



// lấy dữ liệu json
$data =
json_decode(
    file_get_contents("php://input")
);



// kiểm tra rỗng
if(
    empty($data->ten_tien_nghi)
) {

    echo json_encode([

        "success" => false,

        "message" =>
        "Vui lòng nhập tên tiện nghi"

    ]);

    exit;

}




// query update
$query = "

UPDATE tien_nghi

SET

    ten_tien_nghi = :ten_tien_nghi

WHERE id = :id

";



$stmt = $db->prepare($query);



// bind dữ liệu
$stmt->bindParam(
    ":ten_tien_nghi",
    $data->ten_tien_nghi
);

$stmt->bindParam(
    ":id",
    $id
);




// execute
if($stmt->execute()) {

    echo json_encode([

        "success" => true,

        "message" =>
        "Cập nhật thành công"

    ]);

} else {

    echo json_encode([

        "success" => false,

        "message" =>
        "Cập nhật thất bại"

    ]);

}

?>