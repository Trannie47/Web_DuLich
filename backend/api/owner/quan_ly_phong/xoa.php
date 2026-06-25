<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$payload = ownerGetJsonInput();
$roomId = (int) ($_POST['id'] ?? $payload['id'] ?? 0);

if ($roomId <= 0) {
    ownerJsonResponse(400, ['success' => false, 'message' => 'Thieu id phong']);
}

try {
    $stmt = $db->prepare("DELETE FROM cho_o WHERE id = :id AND chu_nha_id = :owner_id");
    $stmt->execute([':id' => $roomId, ':owner_id' => $ownerId]);

    if ($stmt->rowCount() === 0) {
        ownerJsonResponse(404, ['success' => false, 'message' => 'Khong tim thay phong de xoa']);
    }

    ownerJsonResponse(200, ['success' => true, 'message' => 'Da xoa phong thanh cong']);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the xoa phong']);
}
