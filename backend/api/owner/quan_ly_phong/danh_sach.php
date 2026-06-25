<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$pagination = ownerSanitizePagination(12);

try {
    $countStmt = $db->prepare("SELECT COUNT(*) FROM cho_o WHERE chu_nha_id = :owner_id");
    $countStmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $countStmt->execute();
    $total = (int) $countStmt->fetchColumn();

    $stmt = $db->prepare(
        "SELECT
            id,
            ten_cho_o,
            loai_cho_o,
            dia_chi,
            thanh_pho,
            mo_ta,
            gia_ngay_thuong,
            gia_cuoi_tuan,
            so_phong_ngu,
            so_phong_tam,
            suc_chua_toi_da,
            anh_bia,
            trang_thai
         FROM cho_o
         WHERE chu_nha_id = :owner_id
         ORDER BY id DESC
         LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();

    ownerJsonResponse(200, [
        'success' => true,
        'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'pagination' => [
            'page' => $pagination['page'],
            'limit' => $pagination['limit'],
            'total' => $total,
            'total_pages' => max(1, (int) ceil($total / $pagination['limit']))
        ]
    ]);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the tai danh sach phong']);
}
