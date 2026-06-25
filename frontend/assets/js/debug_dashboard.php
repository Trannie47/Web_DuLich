<?php
ini_set('display_errors', 1); // Đảm bảo lỗi được hiển thị
error_reporting(E_ALL); // Báo cáo tất cả các loại lỗi
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Debug Dashboard API</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        h2 { color: #0d9488; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        pre { background-color: #f0f0f0; padding: 15px; border-radius: 5px; white-space: pre-wrap; word-wrap: break-word; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🔬 Debug Dashboard API Queries</h1>
<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<h2 class='error'>❌ Lỗi kết nối Database</h2>";
    die();
}

echo "<h2>✅ Kết nối Database thành công</h2>";

// Hardcode ID của khách hàng demo để test
$test_user_id = 103; // ID của khachhang@stayhub.vn từ file dat_phong_db.sql
echo "<p>Đang test với ID khách hàng: <strong>$test_user_id</strong></p>";

// --- Test API Thống kê ---
echo "<h2>1. Test Query Thống Kê (lay_thong_ke.php)</h2>";
try {
    $query_stats = "SELECT trang_thai, COUNT(id) AS so_luong FROM dat_phong WHERE khach_hang_id = :id GROUP BY trang_thai";
    $stmt_stats = $db->prepare($query_stats);
    $stmt_stats->bindParam(":id", $test_user_id);
    $stmt_stats->execute();
    $results = $stmt_stats->fetchAll(PDO::FETCH_KEY_PAIR);
    
    echo "<p>Query thành công. Dữ liệu thô từ DB:</p>";
    echo "<pre>";
    print_r($results);
    echo "</pre>";

} catch (PDOException $e) {
    echo "<p class='error'>Lỗi PDO: " . $e->getMessage() . "</p>";
}

// --- Test API Danh sách Đặt phòng ---
echo "<h2>2. Test Query Danh sách Đặt phòng (lay_danh_sach.php)</h2>";
try {
    $query_list = "SELECT dp.id, dp.tong_tien, dp.trang_thai, co.ten_cho_o 
                   FROM dat_phong AS dp 
                   JOIN cho_o AS co ON dp.cho_o_id = co.id 
                   WHERE dp.khach_hang_id = :id";
    $stmt_list = $db->prepare($query_list);
    $stmt_list->bindParam(":id", $test_user_id);
    $stmt_list->execute();
    $bookings = $stmt_list->fetchAll(PDO::FETCH_ASSOC);

    echo "<p>Query thành công. Dữ liệu trả về:</p>";
    echo "<pre>";
    print_r($bookings);
    echo "</pre>";

} catch (PDOException $e) {
    echo "<p class='error'>Lỗi PDO: " . $e->getMessage() . "</p>";
}
?>
</body>
</html>