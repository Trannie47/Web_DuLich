<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$pagination = ownerSanitizePagination(10);
$trangThai = ownerGetRequestValue('trang_thai', '');
$search = trim((string) ownerGetRequestValue('search', ''));

$allowedStatuses = ['', 'cho_xac_nhan', 'da_xac_nhan', 'hoan_thanh', 'da_huy'];
if (!in_array($trangThai, $allowedStatuses, true)) {
    ownerJsonResponse(400, ['success' => false, 'message' => 'Trang thai loc khong hop le']);
}

try {
    $whereClauses = ['co.chu_nha_id = :owner_id'];
    $params = [':owner_id' => $ownerId];

    if ($trangThai !== '') {
        $whereClauses[] = 'dp.trang_thai = :trang_thai';
        $params[':trang_thai'] = $trangThai;
    }

    if ($search !== '') {
        $whereClauses[] = '(dp.ma_dat_phong LIKE :search OR nd.ho_ten LIKE :search OR co.ten_cho_o LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }

    $whereSql = implode(' AND ', $whereClauses);

    $countStmt = $db->prepare(
        "SELECT COUNT(*)
         FROM dat_phong dp
         INNER JOIN cho_o co ON co.id = dp.cho_o_id
         INNER JOIN nguoi_dung nd ON nd.id = dp.khach_hang_id
         WHERE $whereSql"
    );
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value);
    }
    $countStmt->execute();
    $total = (int) $countStmt->fetchColumn();

    $summaryStmt = $db->prepare(
        "SELECT
            SUM(CASE WHEN dp.trang_thai = 'cho_xac_nhan' THEN 1 ELSE 0 END) AS cho_xac_nhan,
            SUM(CASE WHEN dp.trang_thai = 'da_xac_nhan' THEN 1 ELSE 0 END) AS da_xac_nhan,
            SUM(CASE WHEN dp.trang_thai = 'hoan_thanh' THEN 1 ELSE 0 END) AS hoan_thanh,
            COUNT(dp.id) AS tat_ca
         FROM dat_phong dp
         INNER JOIN cho_o co ON co.id = dp.cho_o_id
         WHERE co.chu_nha_id = :owner_id"
    );
    $summaryStmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $summaryStmt->execute();
    $summary = $summaryStmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $stmt = $db->prepare(
        "SELECT
            dp.id,
            dp.ma_dat_phong,
            nd.ho_ten AS khach_hang_ten,
            co.ten_cho_o,
            dp.ngay_nhan_phong,
            dp.ngay_tra_phong,
            dp.tong_tien,
            dp.trang_thai
         FROM dat_phong dp
         INNER JOIN cho_o co ON co.id = dp.cho_o_id
         INNER JOIN nguoi_dung nd ON nd.id = dp.khach_hang_id
         WHERE $whereSql
         ORDER BY dp.id DESC
         LIMIT :limit OFFSET :offset"
    );

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();

    ownerJsonResponse(200, [
        'success' => true,
        'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
        'summary' => [
            'tat_ca' => (int) ($summary['tat_ca'] ?? 0),
            'cho_xac_nhan' => (int) ($summary['cho_xac_nhan'] ?? 0),
            'da_xac_nhan' => (int) ($summary['da_xac_nhan'] ?? 0),
            'hoan_thanh' => (int) ($summary['hoan_thanh'] ?? 0)
        ],
        'pagination' => [
            'page' => $pagination['page'],
            'limit' => $pagination['limit'],
            'total' => $total,
            'total_pages' => max(1, (int) ceil($total / $pagination['limit']))
        ]
    ]);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the tai danh sach dat phong']);
}
