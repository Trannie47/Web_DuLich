<?php

header("Content-Type: application/json");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

$query = "

SELECT *

FROM tien_nghi

ORDER BY id DESC

";

$stmt = $db->prepare($query);

$stmt->execute();

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([

    "success" => true,
    "data" => $data

]);

?>