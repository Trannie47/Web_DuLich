<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$payload = ownerGetJsonInput();

$bookingId = (int) ($_POST['id'] ?? $payload['id'] ?? 0);
$trangThaiMoi = ownerFormatBookingStatus((string) ($_POST['trang_thai_moi'] ?? $payload['trang_thai_moi'] ?? ''));

if ($bookingId <= 0 || $trangThaiMoi === '') {
    ownerJsonResponse(400, ['success' => false, 'message' => 'Thong tin cap nhat khong hop le']);
}

try {
    $checkStmt = $db->prepare(
        "SELECT dp.id
         FROM dat_phong dp
         INNER JOIN cho_o co ON co.id = dp.cho_o_id
         WHERE dp.id = :booking_id AND co.chu_nha_id = :owner_id
         LIMIT 1"
    );
    $checkStmt->execute([
        ':booking_id' => $bookingId,
        ':owner_id' => $ownerId
    ]);

    if (!$checkStmt->fetchColumn()) {
        ownerJsonResponse(404, ['success' => false, 'message' => 'Khong tim thay don dat phong']);
    }

    $stmt = $db->prepare("UPDATE dat_phong SET trang_thai = :trang_thai WHERE id = :booking_id");
    $stmt->execute([
        ':trang_thai' => $trangThaiMoi,
        ':booking_id' => $bookingId
    ]);

    ownerJsonResponse(200, ['success' => true, 'message' => 'Cap nhat trang thai dat phong thanh cong']);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the cap nhat trang thai dat phong']);
}
