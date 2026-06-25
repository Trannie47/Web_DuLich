<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo Tài Khoản Demo</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; padding: 20px; line-height: 1.6; color: #333; }
        .container { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background: #f9f9f9; }
        h1, h2 { color: #0d9488; }
        p { margin: 5px 0; }
        code { background-color: #e9ecef; padding: 2px 5px; border-radius: 3px; }
        .error { color: #dc3545; font-weight: bold; }
        .success { color: #28a745; font-weight: bold; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
<?php
// Gọi cấu hình database
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<h1 class='error'>❌ Lỗi kết nối Database</h1>";
    die();
}

echo "<h1>🔧 Bắt đầu tạo/cập nhật tài khoản Demo</h1>";

try {
    // 1. Tạo bảng `nguoi_dung` nếu chưa tồn tại, dựa trên schema chuẩn
    $db->exec("
        CREATE TABLE IF NOT EXISTS `nguoi_dung` (
          `id` int NOT NULL AUTO_INCREMENT,
          `ho_ten` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `mat_khau` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `so_dien_thoai` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
          `anh_dai_dien` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
          `vai_tro` enum('khach_hang','chu_nha','quan_tri') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'khach_hang',
          `trang_thai` int DEFAULT '1' COMMENT '1: Hoạt động, 0: Tạm khóa',
          `ngay_tao` datetime DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "<p><span class='success'>✅ Đã kiểm tra/tạo bảng <strong>nguoi_dung</strong>.</span></p>";

    // 2. Thêm các tài khoản demo (sử dụng INSERT IGNORE để không báo lỗi nếu đã tồn tại)
    $mat_khau_chung = password_hash('123456', PASSWORD_BCRYPT);
    $query = "INSERT IGNORE INTO nguoi_dung (ho_ten, email, mat_khau, so_dien_thoai, vai_tro) VALUES 
    ('Admin StayHub', 'admin@stayhub.vn', :mk, '0999999999', 'quan_tri'),
    ('Chủ Nhà Demo', 'chunha@stayhub.vn', :mk, '0888888888', 'chu_nha'),
    ('Khách Hàng Demo', 'khachhang@stayhub.vn', :mk, '0777777777', 'khach_hang')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':mk', $mat_khau_chung);
    $stmt->execute();
    echo "<p><span class='success'>✅ Đã thêm/cập nhật các tài khoản demo.</span></p>";

    echo "<hr><h2>🎉 Hoàn tất! Các tài khoản demo đã sẵn sàng.</h2>";
    echo "<p>Bây giờ, bạn hãy truy cập vào <code>/backend/tao_du_lieu_dat_phong.php</code> để tạo dữ liệu mẫu cho Chỗ Ở và Đặt Phòng.</p>";

} catch (Exception $e) {
    echo "<h2 class='error'>❌ Đã xảy ra lỗi:</h2>";
    echo "<p class='error'>" . $e->getMessage() . "</p>";
}
?>
</div>
</body>
</html>