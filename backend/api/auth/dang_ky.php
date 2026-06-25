<?php
// Cho phép truy cập từ mọi nguồn (CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Gọi file kết nối database
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Kiểm tra kết nối database
if (!$db) {
    http_response_code(503);
    echo json_encode(array("success" => false, "message" => "Không thể kết nối đến cơ sở dữ liệu."));
    exit();
}

// Lấy dữ liệu JSON từ Frontend
$data = json_decode(file_get_contents("php://input"));

// Kiểm tra dữ liệu đầu vào không được rỗng
if (!empty($data->ho_ten) && !empty($data->email) && !empty($data->mat_khau) && !empty($data->vai_tro)) {
    
    // Kiểm tra xem email đã tồn tại chưa
    $check_email_query = "SELECT id FROM nguoi_dung WHERE email = :email LIMIT 1";
    $check_stmt = $db->prepare($check_email_query);
    $check_stmt->bindParam(":email", $data->email);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Email này đã được đăng ký."));
        exit();
    }

    // Mã hóa mật khẩu bằng BCRYPT
    $mat_khau_ma_hoa = password_hash($data->mat_khau, PASSWORD_BCRYPT);
    $so_dien_thoai = isset($data->so_dien_thoai) ? $data->so_dien_thoai : null;

    // Câu lệnh thêm người dùng
    $query = "INSERT INTO nguoi_dung (ho_ten, email, mat_khau, so_dien_thoai, vai_tro) 
              VALUES (:ho_ten, :email, :mat_khau, :so_dien_thoai, :vai_tro)";
              
    $stmt = $db->prepare($query);

    // Ràng buộc dữ liệu
    $stmt->bindParam(":ho_ten", $data->ho_ten);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":mat_khau", $mat_khau_ma_hoa);
    $stmt->bindParam(":so_dien_thoai", $so_dien_thoai);
    $stmt->bindParam(":vai_tro", $data->vai_tro);

    // Thực thi
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array("success" => true, "message" => "Đăng ký tài khoản thành công."));
    } else {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Không thể đăng ký tài khoản. Hệ thống lỗi."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Vui lòng điền đầy đủ thông tin."));
}
?>