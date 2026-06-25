<?php
require_once dirname(__DIR__) . '/_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ownerJsonResponse(405, ['success' => false, 'message' => 'Phuong thuc khong hop le']);
}

$db = ownerGetDatabaseConnection();
$ownerId = ownerRequireAuth();
$payload = ownerGetJsonInput();

$tenChoO = trim($_POST['ten_cho_o'] ?? $payload['ten_cho_o'] ?? '');
$loaiChoO = trim($_POST['loai_cho_o'] ?? $payload['loai_cho_o'] ?? 'Homestay');
$diaChi = trim($_POST['dia_chi'] ?? $payload['dia_chi'] ?? '');
$thanhPho = trim($_POST['thanh_pho'] ?? $payload['thanh_pho'] ?? '');
$moTa = trim($_POST['mo_ta'] ?? $payload['mo_ta'] ?? '');
$anhBia = trim($_POST['anh_bia'] ?? $payload['anh_bia'] ?? '');
$soPhongNgu = max(1, (int) ($_POST['so_phong_ngu'] ?? $payload['so_phong_ngu'] ?? 1));
$soPhongTam = max(1, (int) ($_POST['so_phong_tam'] ?? $payload['so_phong_tam'] ?? 1));
$sucChuaToiDa = max(1, (int) ($_POST['suc_chua_toi_da'] ?? $payload['suc_chua_toi_da'] ?? 1));
$giaNgayThuong = (float) ($_POST['gia_ngay_thuong'] ?? $payload['gia_ngay_thuong'] ?? 0);
$giaCuoiTuan = (float) ($_POST['gia_cuoi_tuan'] ?? $payload['gia_cuoi_tuan'] ?? 0);
$trangThai = ownerFormatRoomStatus((string) ($_POST['trang_thai'] ?? $payload['trang_thai'] ?? 'cho_duyet'));

if ($tenChoO === '' || $diaChi === '' || $thanhPho === '' || $giaNgayThuong <= 0) {
    ownerJsonResponse(400, ['success' => false, 'message' => 'Vui long nhap day du thong tin phong']);
}

try {
    $stmt = $db->prepare(
        "INSERT INTO cho_o (
            chu_nha_id, ten_cho_o, loai_cho_o, dia_chi, thanh_pho, mo_ta, anh_bia,
            so_phong_ngu, so_phong_tam, suc_chua_toi_da, gia_ngay_thuong, gia_cuoi_tuan, trang_thai
         ) VALUES (
            :owner_id, :ten_cho_o, :loai_cho_o, :dia_chi, :thanh_pho, :mo_ta, :anh_bia,
            :so_phong_ngu, :so_phong_tam, :suc_chua_toi_da, :gia_ngay_thuong, :gia_cuoi_tuan, :trang_thai
         )"
    );
    $stmt->execute([
        ':owner_id' => $ownerId,
        ':ten_cho_o' => $tenChoO,
        ':loai_cho_o' => $loaiChoO,
        ':dia_chi' => $diaChi,
        ':thanh_pho' => $thanhPho,
        ':mo_ta' => $moTa,
        ':anh_bia' => $anhBia,
        ':so_phong_ngu' => $soPhongNgu,
        ':so_phong_tam' => $soPhongTam,
        ':suc_chua_toi_da' => $sucChuaToiDa,
        ':gia_ngay_thuong' => $giaNgayThuong,
        ':gia_cuoi_tuan' => $giaCuoiTuan > 0 ? $giaCuoiTuan : null,
        ':trang_thai' => $trangThai
    ]);

    ownerJsonResponse(200, [
        'success' => true,
        'message' => 'Them phong moi thanh cong',
        'id' => (int) $db->lastInsertId()
    ]);
} catch (PDOException $exception) {
    ownerJsonResponse(500, ['success' => false, 'message' => 'Khong the them phong moi']);
}
