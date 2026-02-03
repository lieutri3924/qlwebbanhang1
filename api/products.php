<?php
include 'db_config.php';

$method = $_SERVER['REQUEST_METHOD'];

// LẤY DANH SÁCH
if ($method == 'GET') {
    $search = $_GET['search'] ?? '';
    $filter = $_GET['filter'] ?? '';
    
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($search) {
        $sql .= " AND (product_name LIKE ? OR product_id = ?)";
        $params[] = "%$search%"; $params[] = $search;
    }
    if ($filter == 'out') $sql .= " AND stock_quantity = 0";
    if ($filter == 'low') $sql .= " AND stock_quantity > 0 AND stock_quantity < 10";

    $stmt = $conn->prepare($sql . " ORDER BY product_id DESC");
    $stmt->execute($params);
    sendResponse(true, "Lấy dữ liệu thành công", $stmt->fetchAll(PDO::FETCH_ASSOC));
}

// THÊM HOẶC SỬA SẢN PHẨM (Đã bổ sung chặn trùng tên)
if ($method == 'POST') {
    checkPrivilege([1, 2]); 
    
    $id = $_POST['product_id'] ?? null;
    $name = trim($_POST['product_name']); // Dùng trim để loại bỏ khoảng trắng thừa
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];

    // 1. KIỂM TRA TRÙNG TÊN
    if ($id) {
        // Nếu là UPDATE: Tìm xem có sản phẩm nào khác trùng tên này không (trừ chính nó)
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE product_name = ? AND product_id != ?");
        $checkStmt->execute([$name, $id]);
    } else {
        // Nếu là INSERT: Tìm xem tên này đã tồn tại chưa
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE product_name = ?");
        $checkStmt->execute([$name]);
    }

    if ($checkStmt->fetchColumn() > 0) {
        sendResponse(false, "Lỗi: Tên sản phẩm '$name' đã tồn tại trong kho!");
        exit();
    }

    // 2. XỬ LÝ LƯU DỮ LIỆU
    if ($id) { // UPDATE
        $sql = "UPDATE products SET product_name=?, price=?, stock_quantity=? WHERE product_id=?";
        $args = [$name, $price, $stock, $id];
        
        if (!empty($_FILES['image']['name'])) {
            $img = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "../img/" . $img);
            $sql = "UPDATE products SET product_name=?, price=?, stock_quantity=?, image=? WHERE product_id=?";
            $args = [$name, $price, $stock, $img, $id];
        }
    } else { // INSERT
        $img = "default.jpg";
        if (!empty($_FILES['image']['name'])) {
            $img = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "../img/" . $img);
        }
        $sql = "INSERT INTO products (product_name, price, stock_quantity, image, category_id) VALUES (?, ?, ?, ?, 1)";
        $args = [$name, $price, $stock, $img];
    }

    $stmt = $conn->prepare($sql);
    if ($stmt->execute($args)) {
        sendResponse(true, "Cập nhật sản phẩm thành công!");
    } else {
        sendResponse(false, "Có lỗi xảy ra khi lưu dữ liệu!");
    }
}

// XÓA SẢN PHẨM
if ($method == 'DELETE') {
    checkPrivilege([1, 2]);
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->execute([$id]);
    sendResponse(true, "Đã xóa sản phẩm!");
}