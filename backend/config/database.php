<?php
class Database {
    // Thông tin kết nối cơ sở dữ liệu mặc định (XAMPP/WAMP)
    private $host = "localhost";
    private $db_name = "dat_phong_db";
    private $username = "root";
    private $password = "";
    public $conn;

    // Phương thức tạo kết nối
    public function getConnection() {
        $this->conn = null;

        try {
            // Khởi tạo kết nối PDO
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username, 
                $this->password
            );
            
            // Cài đặt chế độ báo lỗi PDO
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Thiết lập font chữ UTF-8 để không bị lỗi tiếng Việt
            $this->conn->exec("set names utf8mb4");
            
        } catch(PDOException $exception) {
            // Xử lý lỗi nếu kết nối thất bại
            // KHÔNG BAO GIỜ echo lỗi trong file config cho API.
            // Việc này sẽ phá vỡ định dạng JSON trả về.
            // Chỉ cần trả về null, code gọi API sẽ xử lý.
        }

        return $this->conn;
    }
}
?>
