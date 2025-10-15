<?php
session_start();
require_once 'config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ดึงข้อมูลสินค้าในตะกร้า
 $stmt = $pdo->prepare("
    SELECT c.quantity, p.product_id, p.product_name, p.price, p.image 
    FROM cart c 
    JOIN products p ON c.product_id = p.product_id 
    WHERE c.user_id = ?
");
 $stmt->execute([$_SESSION['user_id']]);
 $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// คำนวณราคารวม
 $totalPrice = 0;
foreach ($cartItems as $item) {
    $totalPrice += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตะกร้าสินค้า</title>
    <!-- ใช้ CSS เหมือน index.php -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* นำเอา CSS จาก index.php มาใส่ทั้งหมด แล้วเพิ่มเติม */
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, var(--pastel-yellow), var(--pastel-green)); min-height: 100vh; }
        :root { --pastel-pink: #ffd1dc; --pastel-purple: #e6e6fa; --pastel-blue: #add8e6; --pastel-yellow: #ffffe0; --pastel-green: #f0fff0; --text-color: #555; --white: #ffffff; }
        .navbar { background: linear-gradient(90deg, var(--pastel-pink), var(--pastel-purple)) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand, .nav-link { color: var(--white) !important; font-weight: 600; }
        .cart-container { background: var(--white); border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 2rem; margin-top: 2rem; }
        .cart-item { display: flex; align-items: center; border-bottom: 1px solid #eee; padding: 1rem 0; }
        .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; margin-right: 1rem; }
        .cart-item-details { flex-grow: 1; }
        .cart-item-price { font-weight: 700; color: #e74c3c; }
        .quantity-control { display: flex; align-items: center; }
        .quantity-control button { background: var(--pastel-pink); border: none; width: 30px; height: 30px; border-radius: 5px; }
        .quantity-control input { width: 50px; text-align: center; border: 1px solid #ddd; border-radius: 5px; margin: 0 0.5rem; }
        .btn-checkout { background: linear-gradient(45deg, var(--pastel-blue), var(--pastel-purple)); border: none; color: white; font-weight: 700; border-radius: 10px; padding: 0.75rem 2rem; }
    </style>
</head>
<body>
    <!-- Navbar (เหมือน index.php) -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🧸 ร้านตุ๊กตาน่ารัก</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">หน้าแรก</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">👋 สวัสดี, <?= htmlspecialchars($_SESSION['username']) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">ออกจากระบบ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="cart-container">
            <h2 class="mb-4">🛒 ตะกร้าสินค้าของฉัน</h2>
            <?php if (empty($cartItems)): ?>
                <p class="text-center">ตะกร้าของคุณว่างเปล่า</p>
                <div class="text-center">
                    <a href="index.php" class="btn btn-primary">ไปช้อปปิ้งกันเลย!</a>
                </div>
            <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <img src="product_images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                        <div class="cart-item-details">
                            <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                            <p class="cart-item-price">฿<?= number_format($item['price'], 2) ?></p>
                        </div>
                        <div class="quantity-control">
                            <button onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>
                            <input type="text" value="<?= $item['quantity'] ?>" id="qty-<?= $item['product_id'] ?>" readonly>
                            <button onclick="updateCart(<?= $item['product_id'] ?>, <?= $item['quantity'] + 1 ?>)">+</button>
                        </div>
                        <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?= $item['product_id'] ?>)">ลบ</button>
                    </div>
                <?php endforeach; ?>
                <div class="text-end mt-4">
                    <h4>รวมทั้งหมด: ฿<?= number_format($totalPrice, 2) ?></h4>
                    <a href="checkout.php" class="btn btn-checkout btn-lg mt-2">ดำเนินการชำระเงิน</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function updateCart(productId, newQuantity) {
        if (newQuantity < 1) return;
        fetch('cart_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&quantity=${newQuantity}&action=update`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'เกิดข้อผิดพลาด');
            }
        });
    }

    function removeFromCart(productId) {
        if (confirm('คุณต้องการลบสินค้านี้จากตะกร้าใช่หรือไม่?')) {
            fetch('cart_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&action=remove`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'เกิดข้อผิดพลาด');
                }
            });
        }
    }
    </script>
</body>
</html>