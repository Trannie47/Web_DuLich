<?php
header('Content-Type: text/html; charset=utf-8');
include_once 'config/database.php';

$db = (new Database())->getConnection();
if (!$db) {
    die('Khong the ket noi den co so du lieu');
}

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
    CREATE TABLE IF NOT EXISTS nguoi_dung (
        id int NOT NULL AUTO_INCREMENT,
        ho_ten varchar(255) NOT NULL,
        email varchar(100) NOT NULL,
        mat_khau varchar(255) NOT NULL,
        so_dien_thoai varchar(20) DEFAULT NULL,
        anh_dai_dien varchar(255) DEFAULT NULL,
        vai_tro enum('khach_hang','chu_nha','quan_tri') DEFAULT 'khach_hang',
        trang_thai int DEFAULT 1,
        ngay_tao datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$db->exec("
    CREATE TABLE IF NOT EXISTS cho_o (
        id int NOT NULL AUTO_INCREMENT,
        chu_nha_id int NOT NULL,
        ten_cho_o varchar(255) NOT NULL,
        loai_cho_o varchar(100) NOT NULL,
        dia_chi varchar(255) NOT NULL,
        thanh_pho varchar(100) NOT NULL,
        mo_ta text,
        anh_bia varchar(255) DEFAULT NULL,
        so_phong_ngu int DEFAULT 1,
        so_phong_tam int DEFAULT 1,
        suc_chua_toi_da int DEFAULT 1,
        gia_ngay_thuong decimal(15,2) NOT NULL,
        gia_cuoi_tuan decimal(15,2) DEFAULT NULL,
        trang_thai enum('san_sang','da_dat','bao_tri','cho_duyet') DEFAULT 'cho_duyet',
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$db->exec("
    CREATE TABLE IF NOT EXISTS dat_phong (
        id int NOT NULL AUTO_INCREMENT,
        ma_dat_phong varchar(50) NOT NULL,
        khach_hang_id int NOT NULL,
        cho_o_id int NOT NULL,
        ngay_nhan_phong date NOT NULL,
        ngay_tra_phong date NOT NULL,
        so_khach int NOT NULL,
        so_dem int NOT NULL,
        tong_tien decimal(15,2) NOT NULL,
        trang_thai enum('cho_xac_nhan','da_xac_nhan','hoan_thanh','da_huy') NOT NULL DEFAULT 'cho_xac_nhan',
        PRIMARY KEY (id),
        UNIQUE KEY ma_dat_phong (ma_dat_phong)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$passwordHash = password_hash('123456', PASSWORD_BCRYPT);
$users = [
    ['id' => 100, 'ho_ten' => 'Chủ Nhật Test', 'email' => 'chunhatest@stayhub.vn', 'vai_tro' => 'chu_nha'],
    ['id' => 101, 'ho_ten' => 'Admin StayHub', 'email' => 'admin@stayhub.vn', 'vai_tro' => 'quan_tri'],
    ['id' => 102, 'ho_ten' => 'Chủ Nhà Demo', 'email' => 'chunha@stayhub.vn', 'vai_tro' => 'chu_nha'],
    ['id' => 103, 'ho_ten' => 'Khách Hàng Demo', 'email' => 'khachhang@stayhub.vn', 'vai_tro' => 'khach_hang']
];

$userStmt = $db->prepare("
    INSERT INTO nguoi_dung (id, ho_ten, email, mat_khau, so_dien_thoai, vai_tro, trang_thai)
    VALUES (:id, :ho_ten, :email, :mat_khau, '0900000000', :vai_tro, 1)
    ON DUPLICATE KEY UPDATE
        ho_ten = VALUES(ho_ten),
        mat_khau = VALUES(mat_khau),
        vai_tro = VALUES(vai_tro),
        trang_thai = 1
");

foreach ($users as $user) {
    $userStmt->execute([
        ':id' => $user['id'],
        ':ho_ten' => $user['ho_ten'],
        ':email' => $user['email'],
        ':mat_khau' => $passwordHash,
        ':vai_tro' => $user['vai_tro']
    ]);
}

$db->exec("DELETE FROM dat_phong WHERE cho_o_id BETWEEN 1001 AND 1006");
$db->exec("DELETE FROM cho_o WHERE id BETWEEN 1001 AND 1006");

$rooms = [
    [1001, 100, 'Villa Bờ Hồ Tây', 'Villa', 'Tây Hồ', 'Hà Nội', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80', 2800000, 3200000, 3, 2, 6, 'san_sang'],
    [1002, 100, 'Homestay Cổ Trấn', 'Homestay', 'Trung tâm phố cổ', 'Hội An', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80', 1500000, 1800000, 2, 1, 4, 'bao_tri'],
    [1003, 100, 'Studio View Sông', 'Căn hộ', 'Quận Hải Châu', 'Đà Nẵng', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=800&q=80', 1200000, 1400000, 1, 1, 2, 'san_sang'],
    [1004, 102, 'Villa Biển Đà Nẵng', 'Villa', 'Sơn Trà', 'Đà Nẵng', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80', 1200000, 1500000, 3, 2, 6, 'san_sang'],
    [1005, 102, 'Resort 5 Sao Phú Quốc', 'Resort', 'Bãi Dài', 'Phú Quốc', 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80', 3500000, 3900000, 4, 3, 8, 'da_dat'],
    [1006, 102, 'Homestay Hội An', 'Homestay', 'Phố cổ Hội An', 'Hội An', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80', 900000, 1100000, 2, 1, 4, 'san_sang']
];

$roomStmt = $db->prepare("
    INSERT INTO cho_o (
        id, chu_nha_id, ten_cho_o, loai_cho_o, dia_chi, thanh_pho, mo_ta, anh_bia,
        so_phong_ngu, so_phong_tam, suc_chua_toi_da, gia_ngay_thuong, gia_cuoi_tuan, trang_thai
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($rooms as $room) {
    $roomStmt->execute([
        $room[0],
        $room[1],
        $room[2],
        $room[3],
        $room[4],
        $room[5],
        'Dữ liệu mẫu cho khu vực chủ nhà StayHub.',
        $room[6],
        $room[9],
        $room[10],
        $room[11],
        $room[7],
        $room[8],
        $room[12]
    ]);
}

$bookings = [
    ['SH-OWN-1001', 103, 1004, '2026-05-20', '2026-05-25', 4, 5, 17500000, 'cho_xac_nhan'],
    ['SH-OWN-1002', 103, 1004, '2026-04-10', '2026-04-14', 2, 4, 4800000, 'da_xac_nhan'],
    ['SH-OWN-1003', 103, 1006, '2026-03-15', '2026-03-17', 2, 2, 2400000, 'hoan_thanh'],
    ['SH-OWN-1004', 103, 1001, '2026-06-01', '2026-06-03', 2, 2, 5600000, 'cho_xac_nhan'],
    ['SH-OWN-1005', 103, 1002, '2026-02-11', '2026-02-13', 2, 2, 3000000, 'hoan_thanh'],
    ['SH-OWN-1006', 103, 1003, '2026-01-05', '2026-01-06', 1, 1, 1200000, 'da_xac_nhan']
];

$bookingStmt = $db->prepare("
    INSERT INTO dat_phong (
        ma_dat_phong, khach_hang_id, cho_o_id, ngay_nhan_phong, ngay_tra_phong, so_khach, so_dem, tong_tien, trang_thai
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

foreach ($bookings as $booking) {
    $bookingStmt->execute($booking);
}

echo '<h2>Da tao du lieu mau owner thanh cong.</h2>';
echo '<p>Chu nha 100 va 102 da co 2-3 phong va cac don dat phong mau.</p>';
