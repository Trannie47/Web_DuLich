<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
header("Content-Type: application/json; charset=UTF-8");

include_once "../../../config/database.php";

$database = new Database();

$db = $database->getConnection();

if (!$db) {

    echo json_encode([
        "success" => false,
        "message" => "Lỗi kết nối database"
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"));

if (
    empty($data->ma_dat_phong) ||
    empty($data->khach_hang_id) ||
    empty($data->cho_o_id) ||
    empty($data->ngay_nhan_phong) ||
    empty($data->ngay_tra_phong) ||
    empty($data->so_khach) ||
    empty($data->so_dem) ||
    empty($data->tong_tien)
) {

    echo json_encode([
        "success" => false,
        "message" => "Vui lòng nhập đầy đủ dữ liệu"
    ]);

    exit;
}

try {

    $query = "
    
    INSERT INTO dat_phong
    (
        ma_dat_phong,
        khach_hang_id,
        cho_o_id,
        ngay_nhan_phong,
        ngay_tra_phong,
        so_khach,
        so_dem,
        tong_tien,
        ghi_chu,
        trang_thai
    )

    VALUES
    (
        :ma_dat_phong,
        :khach_hang_id,
        :cho_o_id,
        :ngay_nhan_phong,
        :ngay_tra_phong,
        :so_khach,
        :so_dem,
        :tong_tien,
        :ghi_chu,
        :trang_thai
    )
    ";

    $stmt = $db->prepare($query);

    $stmt->bindParam(
        ":ma_dat_phong",
        $data->ma_dat_phong
    );

    $stmt->bindParam(
        ":khach_hang_id",
        $data->khach_hang_id
    );

    $stmt->bindParam(
        ":cho_o_id",
        $data->cho_o_id
    );

    $stmt->bindParam(
        ":ngay_nhan_phong",
        $data->ngay_nhan_phong
    );

    $stmt->bindParam(
        ":ngay_tra_phong",
        $data->ngay_tra_phong
    );

    $stmt->bindParam(
        ":so_khach",
        $data->so_khach
    );

    $stmt->bindParam(
        ":so_dem",
        $data->so_dem
    );

    $stmt->bindParam(
        ":tong_tien",
        $data->tong_tien
    );

    $ghi_chu =
        $data->ghi_chu ?? "";

    $stmt->bindParam(
        ":ghi_chu",
        $ghi_chu
    );

    $stmt->bindParam(
        ":trang_thai",
        $data->trang_thai
    );

    if ($stmt->execute()) {

        echo json_encode([
            "success" => true,
            "message" => "Thêm đặt phòng thành công"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Không thể thêm dữ liệu"
        ]);
    }

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}