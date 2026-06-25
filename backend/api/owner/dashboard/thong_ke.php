<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();

try {
    $roomStmt = $db->prepare("SELECT COUNT(*) FROM cho_o WHERE chu_nha_id = :owner_id");
    $roomStmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $roomStmt->execute();
    $tongPhong = (int) $roomStmt->fetchColumn();

    $statsStmt = $db->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN dp.trang_thai = 'hoan_thanh' THEN dp.tong_tien ELSE 0 END), 0) AS tong_doanh_thu,
            SUM(CASE WHEN dp.trang_thai = 'cho_xac_nhan' THEN 1 ELSE 0 END) AS so_don_cho_xac_nhan,
            SUM(CASE WHEN dp.trang_thai = 'da_xac_nhan' THEN 1 ELSE 0 END) AS so_don_da_xac_nhan,
            SUM(CASE WHEN dp.trang_thai = 'hoan_thanh' THEN 1 ELSE 0 END) AS so_don_hoan_thanh,
            COUNT(dp.id) AS tong_don
         FROM cho_o co
         LEFT JOIN dat_phong dp ON dp.cho_o_id = co.id
         WHERE co.chu_nha_id = :owner_id"
    );
    $statsStmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $statsStmt->execute();
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

    ownerJsonResponse(200, [
        'success' => true,
        'data' => [
            'tong_phong' => $tongPhong,
            'tong_doanh_thu' => (float) ($stats['tong_doanh_thu'] ?? 0),
            'so_don_cho_xac_nhan' => (int) ($stats['so_don_cho_xac_nhan'] ?? 0),
            'so_don_da_xac_nhan' => (int) ($stats['so_don_da_xac_nhan'] ?? 0),
            'so_don_hoan_thanh' => (int) ($stats['so_don_hoan_thanh'] ?? 0),
            'tong_don' => (int) ($stats['tong_don'] ?? 0)
        ]
    ]);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the tai thong ke chu nha']);
}
