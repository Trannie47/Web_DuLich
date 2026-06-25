<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$roomId = (int) ownerGetRequestValue('id', 0);

if ($roomId <= 0) {
    ownerJsonResponse(400, ['success' => false, 'message' => 'Thieu id phong']);
}

try {
    $stmt = $db->prepare(
        "SELECT
            id,
            ten_cho_o,
            loai_cho_o,
            dia_chi,
            thanh_pho,
            mo_ta,
            anh_bia,
            so_phong_ngu,
            so_phong_tam,
            suc_chua_toi_da,
            gia_ngay_thuong,
            gia_cuoi_tuan,
            trang_thai
         FROM cho_o
         WHERE id = :id AND chu_nha_id = :owner_id
         LIMIT 1"
    );
    $stmt->bindValue(':id', $roomId, PDO::PARAM_INT);
    $stmt->bindValue(':owner_id', $ownerId, PDO::PARAM_INT);
    $stmt->execute();

    $room = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$room) {
        ownerJsonResponse(404, ['success' => false, 'message' => 'Khong tim thay phong']);
    }

    $historyStmt = $db->prepare(
        "SELECT
            dp.id,
            dp.ma_dat_phong,
            dp.ngay_nhan_phong,
            dp.ngay_tra_phong,
            dp.tong_tien,
            dp.trang_thai,
            nd.ho_ten AS khach_hang_ten
         FROM dat_phong dp
         INNER JOIN nguoi_dung nd ON nd.id = dp.khach_hang_id
         WHERE dp.cho_o_id = :room_id
         ORDER BY dp.id DESC
         LIMIT 5"
    );
    $historyStmt->bindValue(':room_id', $roomId, PDO::PARAM_INT);
    $historyStmt->execute();

    ownerJsonResponse(200, [
        'success' => true,
        'data' => $room,
        'lich_su_dat_phong' => $historyStmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the tai chi tiet phong']);
}
