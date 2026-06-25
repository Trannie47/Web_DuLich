<?php

header("Content-Type: application/json; charset=UTF-8");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

$query = "

SELECT
    nd.id,
    nd.ho_ten,
    nd.email,
    nd.so_dien_thoai,
    nd.trang_thai,
    nd.ngay_tao

FROM nguoi_dung nd

WHERE nd.vai_tro = 'chu_nha'

ORDER BY nd.id DESC

";

$stmt = $db->prepare($query);

$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $data
]);