<?php
session_start();
include 'db_config.php';

// Thiết lập header trả về JSON
header('Content-Type: application/json');

// Kiểm tra quyền Admin
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    echo json_encode(["success" => false, "message" => "Bạn không có quyền!"]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

// 1. LẤY DANH SÁCH USER
if ($method == 'GET') {
    try {
        $stmt = $conn->query("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id ORDER BY u.user_id DESC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $users]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
    exit();
}

// 2. THÊM HOẶC SỬA USER
if ($method == 'POST') {
    $id = $_POST['user_id'] ?? null;
    $fullname = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role_id = (int)$_POST['role_id'];

    if (empty($fullname) || empty($username)) {
        echo json_encode(["success" => false, "message" => "Vui lòng nhập đủ tên và username!"]);
        exit();
    }

    if ($id) { 
        // CHẾ ĐỘ CẬP NHẬT
        if (!empty($password)) {
            $sql = "UPDATE users SET full_name=?, username=?, password=?, role_id=? WHERE user_id=?";
            $params = [$fullname, $username, $password, $role_id, $id];
        } else {
            $sql = "UPDATE users SET full_name=?, username=?, role_id=? WHERE user_id=?";
            $params = [$fullname, $username, $role_id, $id];
        }
        
        $conn->prepare($sql)->execute($params);

        // Logic tự hạ quyền
        if ($id == $_SESSION['user_id']) {
            $_SESSION['role_id'] = $role_id;
            $_SESSION['full_name'] = $fullname;
            if ($role_id != 1) {
                echo json_encode(["success" => true, "message" => "Quyền hạn thay đổi!", "redirect" => "index.php"]);
                exit();
            }
        }
        echo json_encode(["success" => true, "message" => "Cập nhật thành công!"]);
    } else { 
        // CHẾ ĐỘ THÊM MỚI
        $sql = "INSERT INTO users (full_name, username, password, role_id) VALUES (?, ?, ?, ?)";
        $conn->prepare($sql)->execute([$fullname, $username, $password, $role_id]);
        echo json_encode(["success" => true, "message" => "Thêm thành công!"]);
    }
    exit();
}

// 3. XÓA USER
if ($method == 'DELETE') {
    $id = $_GET['id'] ?? null;
    if ($id == $_SESSION['user_id']) {
        echo json_encode(["success" => false, "message" => "Không thể tự xóa chính mình!"]);
        exit();
    }
    $conn->prepare("DELETE FROM users WHERE user_id = ?")->execute([$id]);
    echo json_encode(["success" => true, "message" => "Đã xóa!"]);
    exit();
}