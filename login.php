<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - AI SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #0f172a; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .login-card { background: white; padding: 40px; border-radius: 24px; width: 100%; max-width: 420px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
        .btn-dark { background: #0f172a; border: none; border-radius: 12px; padding: 14px; transition: 0.3s; }
        .btn-dark:hover { background: #1e293b; transform: translateY(-2px); }
        .form-control { border-radius: 12px; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .register-link { color: #38bdf8; text-decoration: none; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="fw-bold m-0">AI <span style="color: #38bdf8;">SHOP</span></h2>
            <p class="text-muted small">Chào mừng bạn quay trở lại</p>
        </div>

        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label small fw-bold">Tài khoản</label>
                <input type="text" name="user" class="form-control" placeholder="Nhập tên đăng nhập" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Mật khẩu</label>
                <input type="password" name="pass" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-dark w-100 fw-bold mb-3">ĐĂNG NHẬP</button>
            <div class="text-center">
                <p class="small text-muted m-0">Chưa có tài khoản? 
                    <span class="register-link" data-bs-toggle="modal" data-bs-target="#registerModal">Đăng ký ngay</span>
                </p>
            </div>
        </form>
    </div>

    <!-- Modal Đăng ký -->
    <div class="modal fade" id="registerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pt-4 px-4">
                    <h4 class="fw-bold m-0">Đăng ký thành viên</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="registerForm">
                    <div class="modal-body p-4">
                        <div class="mb-3"><label class="form-label small fw-bold">Họ và tên</label><input type="text" name="full_name" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Tên đăng nhập</label><input type="text" name="username" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label small fw-bold">Mật khẩu</label><input type="password" name="password" class="form-control" required></div>
                    </div>
                    <div class="modal-footer border-0 pb-4 px-4">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">XÁC NHẬN ĐĂNG KÝ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Xử lý Đăng nhập
        document.getElementById('loginForm').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const res = await fetch('api/auth.php?action=login', { method: 'POST', body: formData });
            const data = await res.json();
            if(data.success) window.location.href = 'index.php';
            else alert(data.message);
        };

        // Xử lý Đăng ký
        document.getElementById('registerForm').onsubmit = async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const res = await fetch('api/auth.php?action=register', { method: 'POST', body: formData });
            const data = await res.json();
            alert(data.message);
            if(data.success) location.reload();
        };
    </script>
</body>
</html>