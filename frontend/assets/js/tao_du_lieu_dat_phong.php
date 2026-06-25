<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo Dữ Liệu Mẫu</title>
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
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<h1 class='error'>❌ Lỗi kết nối Database</h1>";
    die();
}

echo "<h1>🚀 Bắt đầu tạo dữ liệu mẫu (Schema từ dat_phong_db.sql)</h1>";

try {
    // 1. Tạo bảng `cho_o` với schema đầy đủ từ file .sql
    $db->exec("
        CREATE TABLE IF NOT EXISTS `cho_o` (
          `id` int NOT NULL AUTO_INCREMENT,
          `chu_nha_id` int NOT NULL,
          `ten_cho_o` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `loai_cho_o` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `dia_chi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `thanh_pho` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `mo_ta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
          `anh_bia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
          `so_phong_ngu` int DEFAULT '1',
          `so_phong_tam` int DEFAULT '1',
          `suc_chua_toi_da` int DEFAULT '1',
          `gia_ngay_thuong` decimal(15,2) NOT NULL,
          `gia_cuoi_tuan` decimal(15,2) DEFAULT NULL,
          `trang_thai` enum('san_sang','da_dat','bao_tri','cho_duyet') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'cho_duyet',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "<p><span class='success'>✅ Đã kiểm tra/tạo bảng <strong>cho_o</strong> theo schema chuẩn.</span></p>";

    // 2. Tạo bảng `dat_phong` với schema đầy đủ từ file .sql
    $db->exec("
        CREATE TABLE IF NOT EXISTS `dat_phong` (
          `id` int NOT NULL AUTO_INCREMENT,
          `ma_dat_phong` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
          `khach_hang_id` int NOT NULL,
          `cho_o_id` int NOT NULL,
          `ngay_nhan_phong` date NOT NULL,
          `ngay_tra_phong` date NOT NULL,
          `so_khach` int NOT NULL,
          `so_dem` int NOT NULL,
          `tong_tien` decimal(15,2) NOT NULL,
          `trang_thai` enum('cho_xac_nhan','da_xac_nhan','hoan_thanh','da_huy') NOT NULL DEFAULT 'cho_xac_nhan',
          PRIMARY KEY (`id`),
          UNIQUE KEY `ma_dat_phong` (`ma_dat_phong`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "<p><span class='success'>✅ Đã kiểm tra/tạo bảng <strong>dat_phong</strong> theo schema chuẩn.</span></p>";

    // 3. Lấy ID của chủ nhà và khách hàng demo
    echo "<h2>DEBUG: Lấy thông tin người dùng demo...</h2>";
    $query_user = "SELECT email, id FROM nguoi_dung WHERE email IN ('chunha@stayhub.vn', 'khachhang@stayhub.vn')";
    echo "<p>Chạy query: <code>$query_user</code></p>";
    $stmt_user = $db->query($query_user);
    $users = $stmt_user->fetchAll(PDO::FETCH_KEY_PAIR);

    echo "<p>Kết quả từ fetchAll(PDO::FETCH_KEY_PAIR):</p>";
    echo "<pre>";
    var_dump($users); // DEBUG STEP
    echo "</pre>";

    $chu_nha_id = $users['chunha@stayhub.vn'] ?? 0;
    $khach_hang_id = $users['khachhang@stayhub.vn'] ?? 0;

    echo "<p>ID Chủ nhà: <strong>$chu_nha_id</strong> | ID Khách hàng: <strong>$khach_hang_id</strong></p>";

    if (!$chu_nha_id || !$khach_hang_id) {
        throw new Exception("Không tìm thấy tài khoản demo 'chunha@stayhub.vn' hoặc 'khachhang@stayhub.vn'. Vui lòng kiểm tra kết quả var_dump ở trên và đảm bảo bảng 'nguoi_dung' có dữ liệu chính xác.");
    }
    echo "<p><span class='success'>✅ Đã lấy được ID người dùng demo.</span></p>";

    // 4. Thêm dữ liệu mẫu cho bảng `cho_o`
    $db->exec("TRUNCATE TABLE `cho_o`"); // Xóa dữ liệu cũ để đảm bảo sạch
    $db->exec("INSERT INTO `cho_o` (`id`, `chu_nha_id`, `ten_cho_o`, `loai_cho_o`, `dia_chi`, `thanh_pho`, `anh_bia`, `gia_ngay_thuong`, `trang_thai`) VALUES
        (1, $chu_nha_id, 'InterContinental Danang Sun Peninsula', 'Resort', 'Bãi Bắc, Bán đảo Sơn Trà', 'Đà Nẵng', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80', 9500000.00, 'san_sang'),
        (2, $chu_nha_id, 'Anantara Hoi An Resort', 'Resort', '1 Phạm Hồng Thái, Phố Cổ', 'Hội An', 'https://images.unsplash.com/photo-1590073242678-70ee3fd28208?auto=format&fit=crop&w=800&q=80', 4200000.00, 'san_sang'),
        (3, $chu_nha_id, 'The Reverie Saigon', 'Khách sạn', '22-36 Nguyễn Huệ, Quận 1', 'TP. Hồ Chí Minh', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80', 7800000.00, 'san_sang'),
        (4, $chu_nha_id, 'Dalat Edensee Lake Resort & Spa', 'Resort', 'Hồ Tuyền Lâm, Khu VII.2', 'Đà Lạt', 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80', 3100000.00, 'san_sang'),
        (5, $chu_nha_id, 'Amanoi', 'Resort', 'Vĩnh Hy, Ninh Hải', 'Ninh Thuận', 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=800&q=80', 25000000.00, 'san_sang')
    ");
    echo "<p><span class='success'>✅ Đã thêm dữ liệu mẫu cho bảng <strong>cho_o</strong>.</span></p>";

    // 5. Xóa các đơn đặt phòng cũ của khách hàng demo và thêm lại để đảm bảo dữ liệu mới nhất
    $db->exec("DELETE FROM `dat_phong` WHERE `khach_hang_id` = $khach_hang_id");
    echo "<p><span class='success'>✅ Đã xóa các đơn đặt phòng cũ của khách hàng demo.</span></p>";

    // Sử dụng prepared statement để chèn dữ liệu, an toàn và dễ debug hơn
    $insert_booking_query = "INSERT INTO `dat_phong` (`ma_dat_phong`, `cho_o_id`, `khach_hang_id`, `ngay_nhan_phong`, `ngay_tra_phong`, `so_khach`, `so_dem`, `tong_tien`, `trang_thai`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_booking = $db->prepare($insert_booking_query);

    $bookings = [
        [1, '2026-06-10', '2026-06-14', 2, 4, 38000000.00, 'da_xac_nhan'],
        [2, '2026-07-01', '2026-07-04', 2, 3, 12600000.00, 'cho_xac_nhan'],
        [4, '2026-04-20', '2026-04-22', 2, 2, 6200000.00, 'hoan_thanh'],
        [3, '2026-03-15', '2026-03-18', 2, 3, 23400000.00, 'da_huy']
    ];

    $inserted_count = 0;
    foreach ($bookings as $booking) {
        $ma_dat_phong = 'SH-' . uniqid();
        $stmt_booking->execute([
            $ma_dat_phong,
            $booking[0],
            $khach_hang_id,
            $booking[1],
            $booking[2],
            $booking[3],
            $booking[4],
            $booking[5],
            $booking[6]
        ]);
        $inserted_count++;
    }
    echo "<p><span class='success'>✅ Đã thêm thành công $inserted_count đơn đặt phòng mẫu.</span></p>";

    echo "<hr><h2>🎉 Hoàn tất! Dữ liệu mẫu đã được tạo/cập nhật.</h2>";
    echo "<p>Bây giờ bạn có thể đăng nhập bằng tài khoản <strong>khachhang@stayhub.vn</strong> (mật khẩu: 123456) và xem kết quả trên trang dashboard.</p>";

} catch (PDOException $e) { // Catch PDO specific exceptions
    echo "<h2 class='error'>❌ Đã xảy ra lỗi PDO:</h2>";
    echo "<p class='error'>" . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<h2 class='error'>❌ Đã xảy ra lỗi Logic:</h2>";
    echo "<p class='error'>" . $e->getMessage() . "</p>";
}
?>
</div>
</body>
</html>