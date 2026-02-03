<?php 
session_start();
// Lấy thông tin user từ session nếu đã đăng nhập
$role_id = isset($_SESSION['role_id']) ? (int)$_SESSION['role_id'] : 0;
$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>AI SHOP - Premium Technology</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        /* Đổi màu chủ đạo sang xanh dương (#38bdf8) giống trang Admin */
        :root { --dark-bg: #1a1c1e; --card-bg: #ffffff; --accent: #38bdf8; }
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        
        .navbar { background: rgba(26, 28, 30, 0.98) !important; backdrop-filter: blur(10px); }
        .navbar-brand span.text-accent { color: var(--accent); }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1350&q=80');
            background-size: cover; height: 450px; display: flex; align-items: center; color: white; border-radius: 0 0 50px 50px;
        }
        
        .product-card { border: none; border-radius: 20px; transition: 0.3s; background: var(--card-bg); overflow: hidden; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        /* Tiêu đề mục có gạch chân màu xanh */
        .section-title { position: relative; padding-bottom: 15px; margin-bottom: 40px; font-weight: 800; border-bottom: 4px solid var(--accent); width: fit-content; }
        
        /* Nút bấm chuyển sang màu xanh/đen */
        .btn-accent { background: var(--accent); color: #1a1c1e; font-weight: 600; border-radius: 50px; transition: 0.3s; }
        .btn-accent:hover { background: #22a6e6; transform: scale(1.05); }
        
        .btn-dark-custom { background: var(--dark-bg); color: white; border-radius: 50px; }
        .btn-dark-custom:hover { background: var(--accent); color: var(--dark-bg); }

        #backToTop { position: fixed; bottom: 30px; right: 30px; display: none; border-radius: 50%; width: 50px; height: 50px; background: var(--accent); color: #1a1c1e; border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php"><span class="text-accent">AI</span> SHOP</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Trang chủ</a></li>
                <?php if ($role_id == 1 || $role_id == 2): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" style="color: var(--accent);" href="#" data-bs-toggle="dropdown">Quản trị</a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <?php if ($role_id == 1): ?>
                            <li><a class="dropdown-item" href="admin.php"><i class="fa fa-users me-2"></i>Quản lý User</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="product_manage.php"><i class="fa fa-box me-2"></i>Quản lý Kho</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-white small">Xin chào, <b style="color: var(--accent);"><?php echo $full_name; ?></b></span>
                    <button onclick="logout()" class="btn btn-sm btn-outline-danger rounded-circle"><i class="fa fa-power-off"></i></button>
                <?php else: ?>
                    <a href="login.php" class="btn btn-accent px-4">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<section class="hero-section mb-5">
    <div class="container">
        <div class="col-md-7">
            <h1 class="display-4 fw-bold mb-3">Thế Hệ Công Nghệ <span style="color: var(--accent);">Tương Lai</span></h1>
            <p class="lead opacity-75">Khám phá các giải pháp và thiết bị AI hàng đầu thế giới ngay tại AI SHOP.</p>
            <a href="#shop-now" class="btn btn-accent btn-lg px-5 py-3 mt-3">MUA NGAY</a>
        </div>
    </div>
</section>

<div class="container mb-5" id="shop-now">
    <h2 class="section-title">Sản Phẩm Mới Nhất</h2>
    <div class="row g-4" id="productGrid">
        <div class="text-center py-5"><div class="spinner-border" style="color: var(--accent);"></div></div>
    </div>
</div>

<footer class="bg-dark text-white py-5 mt-5">
    <div class="container text-center">
        <h4 class="fw-bold mb-4"><span style="color: var(--accent);">AI</span> SHOP</h4>
        <p class="mb-0 opacity-50">&copy; 2026 AI SHOP Premium. Hệ thống quản trị thông minh.</p>
    </div>
</footer>

<button id="backToTop" class="shadow-lg"><i class="fa fa-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Hàm lấy sản phẩm từ API
    async function fetchProducts() {
        try {
            const res = await fetch('api/products.php');
            const result = await res.json();
            const grid = document.getElementById('productGrid');
            
            if (result.success && result.data.length > 0) {
                let html = '';
                result.data.forEach(p => {
                    html += `
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 product-card shadow-sm border-0">
                                <div style="overflow: hidden;">
                                    <img src="img/${p.image || 'default.jpg'}" class="card-img-top" style="height: 220px; object-fit: cover; transition: 0.5s;">
                                </div>
                                <div class="card-body p-4 text-center">
                                    <h6 class="fw-bold mb-2 text-dark">${p.product_name}</h6>
                                    <div class="mb-2"><span class="fs-5 fw-bold text-primary">${new Intl.NumberFormat().format(p.price)}đ</span></div>
                                    <small class="text-muted d-block mb-3 small">Tồn kho: ${p.stock_quantity}</small>
                                    <button class="btn btn-dark-custom w-100 py-2 fw-bold shadow-sm">Thêm vào giỏ</button>
                                </div>
                            </div>
                        </div>`;
                });
                grid.innerHTML = html;
            } else {
                grid.innerHTML = '<div class="col-12 text-center py-5 text-muted">Chưa có sản phẩm nào trong kho.</div>';
            }
        } catch (error) {
            console.error("Lỗi:", error);
            document.getElementById('productGrid').innerHTML = '<p class="text-center text-danger">Không thể kết nối đến máy chủ.</p>';
        }
    }

    async function logout() {
        if(confirm('Bạn có chắc muốn đăng xuất?')) {
            await fetch('api/auth.php?action=logout');
            location.reload();
        }
    }

    window.onload = fetchProducts;

    window.onscroll = () => {
        document.getElementById("backToTop").style.display = window.scrollY > 300 ? "block" : "none";
    };
    document.getElementById("backToTop").onclick = () => window.scrollTo({top: 0, behavior: 'smooth'});
</script>
</body>
</html>