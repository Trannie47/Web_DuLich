<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

include_once '../../config/database.php';

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        "success" => false,
        "message" => "Phuong thuc khong hop le"
    ]);
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    jsonResponse(503, [
        "success" => false,
        "message" => "Khong the ket noi den co so du lieu"
    ]);
}

$rawInput = file_get_contents("php://input");
$jsonData = json_decode($rawInput, true);
if (!is_array($jsonData)) {
    $jsonData = [];
}

$email = trim($_POST['email'] ?? $jsonData['email'] ?? '');
$password = (string) ($_POST['password'] ?? $_POST['mat_khau'] ?? $jsonData['password'] ?? $jsonData['mat_khau'] ?? '');
$roleInput = trim($_POST['vai_tro'] ?? $_POST['role'] ?? $jsonData['vai_tro'] ?? $jsonData['role'] ?? '');

if ($email === '' || $password === '') {
    jsonResponse(400, [
        "success" => false,
        "message" => "Vui long nhap email va mat khau"
    ]);
}

$roleMap = [
    'guest' => 'khach_hang',
    'owner' => 'chu_nha',
    'admin' => 'quan_tri',
    'khach_hang' => 'khach_hang',
    'chu_nha' => 'chu_nha',
    'quan_tri' => 'quan_tri'
];
$expectedRole = $roleMap[$roleInput] ?? '';

try {
    $query = "SELECT id, ho_ten, email, mat_khau, vai_tro, trang_thai
              FROM nguoi_dung
              WHERE email = :email
              LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($password, $user['mat_khau'])) {
        jsonResponse(401, [
            "success" => false,
            "message" => "Sai email hoac mat khau"
        ]);
    }

    if ((int) $user['trang_thai'] !== 1) {
        jsonResponse(403, [
            "success" => false,
            "message" => "Tai khoan da bi khoa"
        ]);
    }

    if ($expectedRole !== '' && $user['vai_tro'] !== $expectedRole) {
        jsonResponse(403, [
            "success" => false,
            "message" => "Tai khoan khong thuoc vai tro da chon"
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['vai_tro'] = $user['vai_tro'];
    $_SESSION['ho_ten'] = $user['ho_ten'];
    $_SESSION['email'] = $user['email'];
    session_write_close();

    jsonResponse(200, [
        "success" => true,
        "message" => "Dang nhap thanh cong",
        "user" => [
            "id" => (int) $user['id'],
            "ho_ten" => $user['ho_ten'],
            "email" => $user['email'],
            "vai_tro" => $user['vai_tro']
        ]
    ]);
} catch (PDOException $exception) {
    jsonResponse(500, [
        "success" => false,
        "message" => "Loi he thong khi dang nhap"
    ]);
}
?>
