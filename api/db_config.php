<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$host = "localhost";
$db_name = "qlwebbanhang";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("set names utf8");
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "Lỗi kết nối: " . $e->getMessage()]);
    exit();
}

// Hàm gửi phản hồi JSON
function sendResponse($success, $message, $data = null) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit();
}

// Kiểm tra quyền Admin/Quản lý
function checkPrivilege($roles = [1, 2]) {
    if (!isset($_SESSION['role_id']) || !in_array($_SESSION['role_id'], $roles)) {
        sendResponse(false, "Bạn không có quyền thực hiện hành động này!");
    }
}