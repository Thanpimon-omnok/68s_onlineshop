<?php
// index.php (หน้าแรกของเว็บไซต์ - เวอร์ชันสมบูรณ์)
session_start();
require_once 'config.php';

// ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
 $stmt = $pdo->query("
    SELECT p.*, c.category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id 
    ORDER BY p.created_at DESC
");
 $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
 $isLoggedIn = isset($_SESSION['user_id']);
 $username = $isLoggedIn ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านตุ๊กตาน่ารัก 🧸</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --pastel-pink: #ffd1dc; --pastel-purple: #e6e6fa; --pastel-blue: #add8e6; --pastel-yellow: #ffffe0; --pastel-green: #f0fff0; --text-color: #555; --white: #ffffff; }
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, var(--pastel-yellow), var(--pastel-green)); min-height: 100vh; }
        .navbar { background: linear-gradient(90deg, var(--pastel-pink), var(--pastel-purple)) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand, .nav-link { color: var(--white) !important; font-weight: 600; }
        .btn-logout { background-color: var(--white); color: #d17dd1 !important; border: none; font-weight: 700; transition: transform 0.2s; }
        .btn-logout:hover { transform: translateY(-2px); }
        .hero-section { background: var(--white); padding: 4rem 2rem; text-align: center; border-radius: 0 0 50px 50px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .hero-section h1 { color: #d17dd1; font-weight: 700; font-size: 3rem; }
        .product-card { background: var(--white); border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%; display: flex; flex-direction: column; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .product-card img { width: 100%; height: 250px; object-fit: cover; }
        .product-card-body { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
        .product-card-title { font-size: 1.1rem; font-weight: 700; color: #9d4edd; margin-bottom: 0.5rem; }
        .product-card-price { font-size: 1.5rem; font-weight: 700; color: #e74c3c; margin-top: auto; }
        .btn-add-cart { background: linear-gradient(45deg, var(--pastel-pink), var(--pastel-blue)); border: none; color: var(--white); font-weight: 700; border-radius: 10px; transition: transform 0.2s; margin-top: 1rem; }
        .btn-add-cart:hover:not(:disabled) { transform: translateY(-2px); color: var(--white); }
        .btn-add-cart:disabled { background: #ccc; cursor: not-allowed; }
        footer { background-color: var(--white) !important; color: #d17dd1 !important; font-weight: 600; margin-top: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🧸 ร้านตุ๊กตาน่ารัก</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item"><a class="nav-link" href="#">👋 สวัสดี, <?= htmlspecialchars($username) ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="cart.php"><i class="bi bi-cart3"></i> ตะกร้าของฉัน</a></li>
                        <li class="nav-item"><a class="nav-link" href="orders.php"><i class="bi bi-box-seam"></i> คำสั่งซื้อของฉัน</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-logout btn-sm ms-2" href="logout.php">ออกจากระบบ</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">เข้าสู่ระบบ</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">สมัครสมาชิก</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="hero-section">
        <h1>🌸 ยินดีต้อนรับสู่ร้านตุ๊กตาน่ารัก 🌸</h1>
        <p>คัดสรรตุ๊กตาและโมเดลตัวละครสุดน่ารัก ไว้ให้คุณแล้ว!</p>
    </div>
    <div class="container mt-5">
        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="product-card">
                            <?php 
                            // Path สำหรับไฟล์ในโฟลเดอร์หลักคือ product_images/
                            $imageName = htmlspecialchars($product['image']);
                            $imagePath = 'product_images/' . $imageName;
                            $placeholderPath = 'https://via.placeholder.com/250x250/ffd1dc/9d4edd?text=No+Image';

                            if (!empty($imageName) && file_exists($imagePath)) {
                                echo '<img src="' . $imagePath . '" class="card-img-top" alt="' . htmlspecialchars($product['product_name']) . '">';
                            } else {
                                echo '<img src="' . $placeholderPath . '" class="card-img-top" alt="' . htmlspecialchars($product['product_name']) . '">';
                            }
                            ?>
                            <div class="product-card-body">
                                <h5 class="product-card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                                <p class="text-muted"><?= htmlspecialchars($product['category_name']) ?></p>
                                <p class="product-card-price">฿<?= number_format($product['price'], 2) ?></p>
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn btn-add-cart w-100" onclick="addToCart(<?= $product['product_id'] ?>)"><i class="bi bi-cart-plus"></i> เพิ่มลงตะกร้า</button>
                                <?php else: ?>
                                    <button class="btn btn-add-cart w-100" disabled><i class="bi bi-x-circle"></i> สินค้าหมด</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center"><h3 class="text-muted">ยังไม่มีสินค้าในร้านครับ ;(</h3></div>
            <?php endif; ?>
        </div>
    </div>
    <footer class="text-center py-3">&copy; 2025 ร้านตุ๊กตาน่ารัก | พัฒนาโดย Thanpimon 💖</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function addToCart(productId) {
        const button = event.target; button.disabled = true; button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>กำลังเพิ่ม...';
        fetch('cart_handler.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', }, body: 'product_id=' + productId + '&action=add' })
        .then(response => response.json()).then(data => { button.innerHTML = '<i class="bi bi-cart-plus"></i> เพิ่มลงตะกร้า'; button.disabled = false; if (data.success) { alert('เพิ่มสินค้าลงตะกร้าเรียบร้อย!'); } else { alert(data.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่'); } })
        .catch(error => { console.error('Error:', error); button.innerHTML = '<i class="bi bi-cart-plus"></i> เพิ่มลงตะกร้า'; button.disabled = false; alert('เกิดข้อผิดพลาดในการเชื่อมต่อ กรุณาลองใหม่'); });
    }
    </script>
</body>
</html>