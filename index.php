<?php

    require_once '../config.php';
    require_once 'auth_admin.php';
    
    // ป้องกัน error ถ้าไม่มีค่าใน session
    $userName = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'ผู้ดูแลระบบ';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แผงควบคุมผู้ดูแลระบบ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:linear-gradient(135deg,#f8e6ff,#fde6f5); font-family:'Segoe UI',sans-serif; min-height:100vh;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm" style="background:linear-gradient(90deg,#c77dff,#e0aaff);">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="#" style="font-size:1.3rem;">💜 Admin Panel</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3 fw-semibold">👤 <?= $userName ?></span>
                <a href="../logout.php" class="btn btn-light btn-sm fw-semibold" style="color:#a74ac7; border:none;">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color:#9d4edd;">ระบบผู้ดูแลระบบ</h2>
            <p class="text-muted" style="color:#b784f1!important;">เลือกเมนูที่ต้องการจัดการ</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <a href="products.php" class="text-decoration-none">
                    <div class="card shadow-sm border-0 text-center p-4 h-100" style="border-radius:12px; background:#f4e1ff; transition:0.3s;">
                        <div class="h1 mb-2" style="color:#a4508b;">📦</div>
                        <h6 class="fw-semibold" style="color:#7a1fa2;">จัดการสินค้า</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="orders.php" class="text-decoration-none">
                    <div class="card shadow-sm border-0 text-center p-4 h-100" style="border-radius:12px; background:#f8e6ff; transition:0.3s;">
                        <div class="h1 mb-2" style="color:#c77dff;">🛒</div>
                        <h6 class="fw-semibold" style="color:#9d4edd;">จัดการคำสั่งซื้อ</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="users.php" class="text-decoration-none">
                    <div class="card shadow-sm border-0 text-center p-4 h-100" style="border-radius:12px; background:#fde6f5; transition:0.3s;">
                        <div class="h1 mb-2" style="color:#d63384;">👥</div>
                        <h6 class="fw-semibold" style="color:#a03bb0;">จัดการสมาชิก</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="category.php" class="text-decoration-none">
                    <div class="card shadow-sm border-0 text-center p-4 h-100" style="border-radius:12px; background:#f7e9ff; transition:0.3s;">
                        <div class="h1 mb-2" style="color:#7b2cbf;">📂</div>
                        <h6 class="fw-semibold" style="color:#8e44ad;">จัดการหมวดหมู่</h6>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-muted py-3 mt-5 shadow-sm" style="background:#fdf2ff; color:#a4508b; font-weight:500;">
            &copy; 2025 ระบบผู้ดูแล | พัฒนาโดย Thanpimon 💖
    </footer>

</body>
</html>

