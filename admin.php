<?php 
session_start();
// Chặn truy cập nếu không phải Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) { 
    header("Location: index.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tài khoản - AI SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-bg: #1a1c1e; --accent: #38bdf8; } 
        body { background: #f4f7f6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: var(--sidebar-bg); color: white; position: fixed; height: 100vh; padding: 20px 0; z-index: 100; }
        .sidebar .nav-link { color: #adb5bd; padding: 15px 25px; text-decoration: none; display: block; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2d3035; color: white; border-left: 4px solid var(--accent); }
        
        /* Main Content */
        .main-content { margin-left: 260px; width: calc(100% - 260px); flex-grow: 1; }
        .top-nav { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        /* Dashboard Cards */
        .card-stat { border: none; border-radius: 16px; background: #fff; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }

        /* Pagination */
        .pagination .page-item .page-link { border: none; border-radius: 8px !important; color: #64748b; padding: 8px 16px; font-weight: 600; background: #fff; margin: 0 2px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .pagination .page-item.active .page-link { background: var(--sidebar-bg) !important; color: var(--accent) !important; }
        
        /* Buttons */
        .btn-add-custom { background: #1a1c1e; color: white; border: none; padding: 10px 24px; border-radius: 50px; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-add-custom:hover { background: var(--accent); color: #1a1c1e; transform: translateY(-2px); }
        
        .table thead th { background: #f8fafc; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; border-top: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-5"><h3 class="fw-bold" style="color: var(--accent);">AI SHOP</h3></div>
    <nav>
        <a href="index.php" class="nav-link"><i class="fa fa-home me-2"></i> Trang chủ</a>
        <a href="admin.php" class="nav-link active"><i class="fa fa-users me-2"></i> Quản lý User</a>
        <a href="product_manage.php" class="nav-link"><i class="fa fa-boxes-stacked me-2"></i> Quản lý Kho</a>
        <a href="#" onclick="logout()" class="nav-link text-danger mt-5"><i class="fa fa-sign-out-alt me-2"></i> Đăng xuất</a>
    </nav>
</div>

<div class="main-content">
    <div class="top-nav d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-secondary">HỆ THỐNG QUẢN TRỊ USER</h5>
        <div class="fw-bold text-primary"><i class="fa fa-user-shield"></i> Admin: <?php echo $_SESSION['full_name']; ?></div>
    </div>

    <div class="p-4">
        <div class="row g-3 mb-4 text-center">
            <div class="col-md-3"><div class="card-stat"><small class="text-muted fw-bold">TỔNG TÀI KHOẢN</small><h2 class="fw-bold mb-0" id="countTotal">0</h2></div></div>
            <div class="col-md-3"><div class="card-stat"><small class="text-success fw-bold">KHÁCH HÀNG</small><h2 class="fw-bold mb-0 text-success" id="countCustomer">0</h2></div></div>
            <div class="col-md-3"><div class="card-stat"><small class="text-danger fw-bold">QUẢN TRỊ VIÊN</small><h2 class="fw-bold mb-0 text-danger" id="countAdmin">0</h2></div></div>
            <div class="col-md-3"><div class="card-stat text-white" style="background: var(--sidebar-bg);"><small class="opacity-75 fw-bold">NHÂN VIÊN</small><h2 class="fw-bold mb-0 text-warning" id="countStaffOnly">0</h2></div></div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">DANH SÁCH THÀNH VIÊN</h5>
                <div class="d-flex gap-3">
                    <input type="text" id="userSearchInput" class="form-control form-control-sm rounded-pill" style="width: 250px;" placeholder="Tìm kiếm..." onkeyup="currentPage=1; displayTable()">
                    <button class="btn btn-add-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">
                        <i class="fa fa-plus-circle"></i> THÊM TÀI KHOẢN
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th width="60">STT</th><th>Họ và Tên</th><th>Username</th><th>Quyền hạn</th><th class="text-center">Thao tác</th></tr>
                    </thead>
                    <tbody id="userTableBody">
                        </tbody>
                </table>
            </div>
            <nav class="mt-4"><ul class="pagination justify-content-center" id="userPagination"></ul></nav>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="userForm">
                <div class="modal-header bg-dark text-white"><h5 class="modal-title">Thông tin tài khoản</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4">
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="mb-3"><label class="small fw-bold">Họ tên</label><input type="text" name="full_name" id="full_name" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">Username</label><input type="text" name="username" id="username" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">Mật khẩu</label><input type="password" name="password" id="password" class="form-control" placeholder="Để trống nếu không đổi"></div>
                    <div class="mb-3">
                        <label class="small fw-bold">Phân quyền</label>
                        <select name="role_id" id="role_id" class="form-select">
                            <option value="1">Quản trị viên (Admin)</option>
                            <option value="2">Nhân viên (Staff)</option>
                            <option value="3" selected>Khách hàng (Customer)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0"><button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2">LƯU DỮ LIỆU</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let allUsers = [];
    let currentPage = 1;
    const rowsPerPage = 10;

    async function loadUsers() {
        try {
            const res = await fetch('api/users.php');
            const text = await res.text(); // Đọc dạng text để debug nếu có lỗi PHP
            const result = JSON.parse(text);
            
            if (result.success) {
                allUsers = result.data;
                displayTable();
            } else {
                console.error("Lỗi từ Server:", result.message);
            }
        } catch (error) {
            console.error("Lỗi Fetch:", error);
            document.getElementById('userTableBody').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Không thể tải dữ liệu. Hãy kiểm tra API!</td></tr>';
        }
    }

    function displayTable() {
        const keyword = document.getElementById('userSearchInput').value.toLowerCase();
        let filtered = allUsers.filter(u => u.full_name.toLowerCase().includes(keyword) || u.username.toLowerCase().includes(keyword));
        
        // Sắp xếp ưu tiên quyền cao hơn lên đầu
        filtered.sort((a, b) => a.role_id - b.role_id);

        document.getElementById('countTotal').innerText = filtered.length;
        document.getElementById('countAdmin').innerText = filtered.filter(u => u.role_id == 1).length;
        document.getElementById('countStaffOnly').innerText = filtered.filter(u => u.role_id == 2).length;
        document.getElementById('countCustomer').innerText = filtered.filter(u => u.role_id == 3).length;

        const start = (currentPage - 1) * rowsPerPage;
        const paginatedItems = filtered.slice(start, start + rowsPerPage);

        let html = '';
        if (paginatedItems.length === 0) {
            html = '<tr><td colspan="5" class="text-center">Không tìm thấy tài khoản nào</td></tr>';
        } else {
            paginatedItems.forEach((u, index) => {
                let badge = u.role_id == 1 ? 'bg-danger' : (u.role_id == 2 ? 'bg-warning text-dark' : 'bg-success');
                html += `<tr>
                    <td class="text-muted fw-bold">${start + index + 1}</td>
                    <td class="fw-bold">${u.full_name}</td>
                    <td class="text-primary">@${u.username}</td>
                    <td><span class="badge rounded-pill ${badge} px-3">${u.role_name}</span></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary border-0 me-1" onclick='editUser(${JSON.stringify(u)})'><i class="fa fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger border-0" onclick="deleteUser(${u.user_id})"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>`;
            });
        }
        document.getElementById('userTableBody').innerHTML = html;
        renderPagination(filtered.length);
    }

    function renderPagination(totalItems) {
        const pageCount = Math.ceil(totalItems / rowsPerPage);
        let html = '';
        if (pageCount > 1) {
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage - 1})"><i class="fa fa-chevron-left"></i></a></li>`;
            for (let i = 1; i <= pageCount; i++) {
                html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
            }
            html += `<li class="page-item ${currentPage === pageCount ? 'disabled' : ''}"><a class="page-link" href="#" onclick="changePage(${currentPage + 1})"><i class="fa fa-chevron-right"></i></a></li>`;
        }
        document.getElementById('userPagination').innerHTML = html;
    }

    function changePage(p) { currentPage = p; displayTable(); }

    document.getElementById('userForm').onsubmit = async (e) => {
        e.preventDefault();
        const res = await fetch('api/users.php', { method: 'POST', body: new FormData(e.target) });
        const result = await res.json();
        
        if(result.success) {
            alert(result.message);
            if (result.redirect) {
                window.location.href = result.redirect; // Tự chuyển hướng nếu bị hạ quyền
                return;
            }
            bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
            loadUsers();
        } else { alert("Lỗi: " + result.message); }
    };

    async function deleteUser(id) { 
        if (confirm('Bạn có chắc muốn xóa tài khoản này?')) { 
            const res = await fetch(`api/users.php?id=${id}`, { method: 'DELETE' }); 
            const result = await res.json();
            alert(result.message);
            loadUsers(); 
        } 
    }

    function editUser(u) {
        document.getElementById('user_id').value = u.user_id;
        document.getElementById('full_name').value = u.full_name;
        document.getElementById('username').value = u.username;
        document.getElementById('role_id').value = u.role_id;
        document.getElementById('password').value = "";
        new bootstrap.Modal(document.getElementById('userModal')).show();
    }

    function resetForm() { document.getElementById('userForm').reset(); document.getElementById('user_id').value = ""; }
    
    async function logout() { 
        if(confirm('Bạn muốn đăng xuất?')) {
            await fetch('api/auth.php?action=logout'); 
            location.href = 'login.php'; 
        }
    }

    window.onload = loadUsers;
</script>
</body>
</html>