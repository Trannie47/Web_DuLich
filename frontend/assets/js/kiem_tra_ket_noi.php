<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiểm tra kết nối Database</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; padding: 20px; line-height: 1.6; }
        .container { max-width: 700px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        code { background-color: #e9ecef; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kiểm tra kết nối Cơ sở dữ liệu</h1>
<?php
include_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();
if ($db) {
    echo "<p class='success'>✅ Thành công! Đã kết nối đến cơ sở dữ liệu <code>dat_phong_db</code>.</p>";
    echo "<p>Bây giờ, bạn hãy truy cập vào <code>/backend/tao_demo.php</code> để tạo dữ liệu mẫu cho các tài khoản.</p>";
} else {
    echo "<p class='error'>❌ Thất bại! Không thể kết nối đến cơ sở dữ liệu. Vui lòng kiểm tra lại thông tin trong file <code>/backend/config/database.php</code> và đảm bảo dịch vụ MySQL của bạn (trong WAMP/XAMPP) đang chạy.</p>";
    // Thông báo lỗi chi tiết hơn đã được hiển thị từ file database.php
}
?>
    </div>
</body>
</html>