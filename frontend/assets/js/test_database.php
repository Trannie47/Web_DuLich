<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chẩn đoán Cơ sở dữ liệu</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; padding: 20px; line-height: 1.6; color: #333; }
        .container { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background: #f9f9f9; }
        h1, h2 { color: #0d9488; }
        .status { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .status.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .status.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔬 Chẩn đoán Cơ sở dữ liệu</h1>
<?php
include_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<div class='status error'><strong>Lỗi:</strong> Không thể kết nối đến cơ sở dữ liệu. Vui lòng kiểm tra file `config/database.php`.</div>";
    die();
}

echo "<div class='status success'><strong>Thành công:</strong> Đã kết nối đến cơ sở dữ liệu `dat_phong_db`.</div>";

echo "<h2>Kiểm tra số lượng bản ghi:</h2>";

$tables_to_check = ['nguoi_dung', 'cho_o', 'dat_phong'];
echo "<table><tr><th>Bảng</th><th>Số lượng bản ghi</th><th>Trạng thái</th></tr>";

foreach ($tables_to_check as $table) {
    try {
        $stmt = $db->query("SELECT COUNT(*) FROM `$table`");
        $count = $stmt->fetchColumn();
        echo "<tr><td>$table</td><td>$count</td><td>✅ Tồn tại</td></tr>";
    } catch (Exception $e) {
        echo "<tr><td>$table</td><td>-</td><td style='color:red;'>❌ Không tồn tại hoặc lỗi</td></tr>";
    }
}
echo "</table>";

?>
</div>
</body>
</html>