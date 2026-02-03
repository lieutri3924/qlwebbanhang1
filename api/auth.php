<?php
include 'db_config.php';

$action = $_GET['action'] ?? '';

if ($action == 'login') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && $pass == $u['password']) { // Lưu ý: Nên dùng password_verify nếu có hash
        $_SESSION['user_id'] = $u['user_id'];
        $_SESSION['full_name'] = $u['full_name'];
        $_SESSION['role_id'] = $u['role_id'];
        sendResponse(true, "Đăng nhập thành công!", ["role_id" => $u['role_id']]);
    } else {
        sendResponse(false, "Sai tài khoản hoặc mật khẩu!");
    }
}

if ($action == 'register') {
    $fn = $_POST['full_name'] ?? '';
    $un = $_POST['username'] ?? '';
    $pw = $_POST['password'] ?? '';

    $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $check->execute([$un]);
    if ($check->rowCount() > 0) {
        sendResponse(false, "Tên đăng nhập đã tồn tại!");
    }

    $stmt = $conn->prepare("INSERT INTO users (full_name, username, password, role_id) VALUES (?, ?, ?, 3)");
    if ($stmt->execute([$fn, $un, $pw])) {
        sendResponse(true, "Đăng ký thành công!");
    }
}

if ($action == 'logout') {
    session_unset();
    session_destroy();
    sendResponse(true, "Đã đăng xuất!");
}