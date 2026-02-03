<?php 
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2)) { 
    header("Location: index.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Kho - AI SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-bg: #1a1c1e; --accent: #38bdf8; } 
        body { background: #f4f7f6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: var(--sidebar-bg); color: white; position: fixed; height: 100vh; padding: 20px 0; z-index: 100; }
        .sidebar .nav-link { color: #adb5bd; padding: 15px 25px; text-decoration: none; display: block; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2d3035; color: white; border-left: 4px solid var(--accent); }
        .main-content { margin-left: 260px; width: calc(100% - 260px); flex-grow: 1; }
        .top-nav { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card-stat { border: none; border-radius: 16px; background: #fff; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .product-img { width: 45px; height: 45px; object-fit: cover; border-radius: 8px; }
        
        /* Phân trang đồng bộ Admin */
        .pagination { gap: 5px; }
        .pagination .page-item .page-link {
            border: none; border-radius: 8px !important; color: #64748b;
            padding: 8px 16px; font-weight: 600; transition: all 0.3s ease;
            background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .pagination .page-item.active .page-link {
            background: var(--sidebar-bg) !important; color: var(--accent) !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .pagination .page-item.disabled .page-link { opacity: 0.5; cursor: not-allowed; }

        .btn-add-custom { 
            background: #1a1c1e; color: white; border: none; padding: 10px 24px; border-radius: 50px; 
            font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; 
        }
        .btn-add-custom:hover { 
            background: var(--accent); color: #1a1c1e; transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(56, 189, 248, 0.4); 
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-5"><h3 class="fw-bold" style="color: var(--accent);">AI SHOP</h3></div>
    <nav>
        <a href="index.php" class="nav-link"><i class="fa fa-home me-2"></i> Trang chủ</a>
        <?php if($_SESSION['role_id']==1): ?><a href="admin.php" class="nav-link"><i class="fa fa-users me-2"></i> Quản lý User</a><?php endif; ?>
        <a href="product_manage.php" class="nav-link active"><i class="fa fa-boxes-stacked me-2"></i> Quản lý Kho</a>
        <a href="#" onclick="logout()" class="nav-link text-danger mt-5"><i class="fa fa-sign-out-alt me-2"></i> Đăng xuất</a>
    </nav>
</div>

<div class="main-content">
    <div class="top-nav d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-secondary">HỆ THỐNG QUẢN LÝ KHO</h5>
        <div class="fw-bold text-primary"><i class="fa fa-user-circle"></i> <?php echo $_SESSION['full_name']; ?></div>
    </div>

    <div class="p-4">
        <div class="row g-3 mb-4 text-center">
            <div class="col-md-4"><div class="card-stat"><small class="text-muted fw-bold">TỔNG SẢN PHẨM</small><h2 class="fw-bold mb-0" id="totalProd">0</h2></div></div>
            <div class="col-md-4"><div class="card-stat"><small class="text-danger fw-bold">ĐÃ HẾT HÀNG</small><h2 class="fw-bold mb-0 text-danger" id="outStock">0</h2></div></div>
            <div class="col-md-4"><div class="card-stat text-white" style="background: var(--sidebar-bg);"><small class="opacity-75 fw-bold">SẮP HẾT HÀNG (< 10)</small><h2 class="fw-bold mb-0 text-warning" id="lowStock">0</h2></div></div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">DANH MỤC HÀNG HÓA</h5>
                <div class="d-flex gap-3">
                    <input type="text" id="prodSearch" class="form-control form-control-sm rounded-pill" style="width: 250px;" placeholder="Tìm sản phẩm..." onkeyup="currentPage=1; displayTable()">
                    <button class="btn btn-add-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
                        <i class="fa fa-plus-circle"></i> NHẬP HÀNG MỚI
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th width="60">STT</th><th>Ảnh</th><th>Tên sản phẩm</th><th>Giá bán</th><th>Tồn kho</th><th class="text-center">Thao tác</th></tr>
                    </thead>
                    <tbody id="productTableBody"></tbody>
                </table>
            </div>
            
            <nav class="mt-4"><ul class="pagination justify-content-center" id="prodPagination"></ul></nav>
        </div>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="productForm">
                <div class="modal-header bg-dark text-white"><h5 class="modal-title">Thông tin hàng hóa</h5></div>
                <div class="modal-body p-4">
                    <input type="hidden" name="product_id" id="product_id">
                    <div class="mb-3"><label class="small fw-bold">Tên sản phẩm</label><input type="text" name="product_name" id="product_name" class="form-control" required></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="small fw-bold">Giá bán</label><input type="number" name="price" id="price" class="form-control" min="0" required></div>
                        <div class="col-6 mb-3"><label class="small fw-bold">Số lượng tồn</label><input type="number" name="stock_quantity" id="stock_quantity" class="form-control" min="0" required></div>
                    </div>
                    <div class="mb-3"><label class="small fw-bold">Hình ảnh</label><input type="file" name="image" class="form-control"></div>
                </div>
                <div class="modal-footer border-0"><button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2">LƯU THÔNG TIN</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let allProducts = [];
    let currentPage = 1;
    const rowsPerPage = 10;

    async function fetchProducts() {
        const res = await fetch('api/products.php');
        const result = await res.json();
        if(result.success) {
            allProducts = result.data;
            displayTable();
        }
    }

    function displayTable() {
        const keyword = document.getElementById('prodSearch').value.toLowerCase();
        let filtered = allProducts.filter(p => p.product_name.toLowerCase().includes(keyword));

        document.getElementById('totalProd').innerText = filtered.length;
        document.getElementById('outStock').innerText = filtered.filter(p => p.stock_quantity == 0).length;
        document.getElementById('lowStock').innerText = filtered.filter(p => p.stock_quantity > 0 && p.stock_quantity < 10).length;

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedItems = filtered.slice(start, end);

        let html = '';
        paginatedItems.forEach((p, index) => {
            html += `<tr>
                <td class="text-muted fw-bold">${start + index + 1}</td>
                <td><img src="img/${p.image}" class="product-img shadow-sm border" onerror="this.src='img/default.jpg'"></td>
                <td class="fw-bold">${p.product_name}</td>
                <td class="text-danger fw-bold">${new Intl.NumberFormat().format(p.price)}đ</td>
                <td><span class="badge rounded-pill ${p.stock_quantity < 10 ? 'bg-danger' : 'bg-success'} px-3">${p.stock_quantity}</span></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary border-0 me-1" onclick='editProduct(${JSON.stringify(p)})'><i class="fa fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline-danger border-0" onclick="deleteProduct(${p.product_id})"><i class="fa fa-trash"></i></button>
                </td>
            </tr>`;
        });
        document.getElementById('productTableBody').innerHTML = html;
        renderPagination(filtered.length);
    }

    function renderPagination(totalItems) {
        const pageCount = Math.ceil(totalItems / rowsPerPage);
        if (pageCount <= 1) { document.getElementById('prodPagination').innerHTML = ''; return; }

        let html = '';
        html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${currentPage - 1})"><i class="fa fa-chevron-left"></i></a>
                 </li>`;

        for (let i = 1; i <= pageCount; i++) {
            html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="changePage(${i})">${i}</a>
                     </li>`;
        }

        html += `<li class="page-item ${currentPage === pageCount ? 'disabled' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${currentPage + 1})"><i class="fa fa-chevron-right"></i></a>
                 </li>`;

        document.getElementById('prodPagination').innerHTML = html;
    }

    function changePage(page) { currentPage = page; displayTable(); }

    document.getElementById('productForm').onsubmit = async (e) => {
        e.preventDefault();
        const res = await fetch('api/products.php', { method: 'POST', body: new FormData(e.target) });
        const data = await res.json();
        
        if(data.success) { 
            alert(data.message); // Hiển thị thông báo thành công
            bootstrap.Modal.getInstance(document.getElementById('productModal')).hide(); 
            fetchProducts(); 
        } else { 
            // Hiển thị thông báo lỗi (bao gồm lỗi TRÙNG TÊN từ API)
            alert("⚠️ " + data.message); 
        }
    };

    async function deleteProduct(id) { if(confirm('Xóa sản phẩm này?')) { await fetch(`api/products.php?id=${id}`, {method:'DELETE'}); fetchProducts(); } }
    
    function editProduct(p) {
        document.getElementById('product_id').value = p.product_id;
        document.getElementById('product_name').value = p.product_name;
        document.getElementById('price').value = p.price;
        document.getElementById('stock_quantity').value = p.stock_quantity;
        new bootstrap.Modal(document.getElementById('productModal')).show();
    }
    
    function resetForm() { document.getElementById('productForm').reset(); document.getElementById('product_id').value = ""; }
    async function logout() { await fetch('api/auth.php?action=logout'); location.href = 'login.php'; }
    window.onload = fetchProducts;
</script>
</body>
</html>