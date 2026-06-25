<?php

header("Content-Type: application/json");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

$id = $_GET["id"];

$query = "

DELETE FROM tien_nghi

WHERE id = :id

";

$stmt = $db->prepare($query);

$stmt->bindParam(":id", $id);

if($stmt->execute()) {

    echo json_encode([

        "success" => true,
        "message" => "Xóa thành công"

    ]);

}