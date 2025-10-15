<?php
session_start();
require_once 'config.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ดึงข้อมูลตะกร้า
 $stmt = $pdo->prepare("SELECT c.quantity, p.product_id, p.product_name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?");
 $stmt->execute([$_SESSION['user_id']]);
 $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ตรวจสอบว่าตะกร้าว่างเปล่าหรือไม่
if (empty($cartItems)) {
    header("Location: cart.php?error=empty");
    exit;
}

 $totalPrice = 0;
foreach ($cartItems as $item) {
    $totalPrice += $item['price'] * $item['quantity'];
}

// จัดการการสั่งซื้อ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $postal_code = trim($_POST['postal_code']);
    $phone = trim($_POST['phone']);

    if (empty($address) || empty($city) || empty($postal_code) || empty($phone)) {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        try {
            $pdo->beginTransaction();
            
            // 1. สร้างคำสั่งซื้อ
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $totalPrice]);
            $order_id = $pdo->lastInsertId();

            // 2. สร้างรายการสินค้าในคำสั่งซื้อ
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
            }

            // 3. สร้างข้อมูลการจัดส่ง
            $stmt = $pdo->prepare("INSERT INTO shipping (order_id, address, city, postal_code, phone, shipping_status) VALUES (?, ?, ?, ?, ?, 'not_shipped')");
            $stmt->execute([$order_id, $address, $city, $postal_code, $phone]);

            // 4. ลบสินค้าในตะกร้า
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $pdo->commit();
            
            // สำเร็จ ให้ redirect ไปหน้าสำเร็จ
            header("Location: order_success.php");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            // แสดงข้อผิดพลาดเพื่อการ Debug (ในสภาพจริงควรปิดส่วนนี้ไป)
            $error = "เกิดข้อผิดพลาดในการสั่งซื้อ กรุณาลองใหม่: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ชำระเงิน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pastel-pink: #ffd1dc; --pastel-purple: #e6e6fa; --pastel-blue: #add8e6; --pastel-yellow: #ffffe0; --pastel-green: #f0fff0; --text-color: #555; --white: #ffffff; }
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, var(--pastel-yellow), var(--pastel-green)); min-height: 100vh; }
        .navbar { background: linear-gradient(90deg, var(--pastel-pink), var(--pastel-purple)) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand, .nav-link { color: var(--white) !important; font-weight: 600; }
        .checkout-container { background: var(--white); border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 2rem; margin-top: 2rem; }
        .form-control, .form-select { border-radius: 10px; border: 2px solid var(--pastel-pink); }
        .btn-place-order { background: linear-gradient(45deg, var(--pastel-blue), var(--pastel-purple)); border: none; color: white; font-weight: 700; border-radius: 10px; padding: 0.75rem 2rem; transition: transform 0.2s; }
        .btn-place-order:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🧸 ร้านตุ๊กตาน่ารัก</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="cart.php">🛒 ตะกร้า</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">👋 สวัสดี, <?= htmlspecialchars($_SESSION['username']) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">ออกจากระบบ</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="checkout-container">
            <h2 class="mb-4">💳 ชำระเงิน</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <h4>ที่อยู่จัดส่ง</h4>
            <!-- ปุ่ม Submit อยู่ใน Form และมีชื่อ -->
            <form method="post" id="checkout-form">
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="address" class="form-label">ที่อยู่</label>
                        <textarea name="address" class="form-control" id="address" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">เมือง</label>
                        <input type="text" name="city" class="form-control" id="city" required>
                    </div>
                    <div class="col-md-6">
                        <label for="postal_code" class="form-label">รหัสไปรษณีย์</label>
                        <input type="text" name="postal_code" class="form-control" id="postal_code" required>
                    </div>
                    <div class="col-12">
                        <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
                        <input type="tel" name="phone" class="form-control" id="phone" required>
                    </div>
                </div>

                <hr>
                <h4>สรุปคำสั่งซื้อ</h4>
                <table class="table">
                    <thead>
                        <tr>
                            <th>รูป</th>
                            <th>สินค้า</th>
                            <th>จำนวน</th>
                            <th>ราคา</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td>
                                <?php 
                                $imageName = htmlspecialchars($item['image']);
                                $imagePath = 'product_images/' . $imageName;
                                $placeholderPath = 'https://via.placeholder.com/50x50/ffd1dc/9d4edd?text=No+Image';

                                if (!empty($imageName) && file_exists($imagePath)) {
                                    echo '<img src="' . $imagePath . '" width="50" height="50" class="rounded" alt="' . htmlspecialchars($item['product_name']) . '">';
                                } else {
                                    echo '<img src="' . $placeholderPath . '" width="50" height="50" class="rounded" alt="' . htmlspecialchars($item['product_name']) . '">';
                                }
                                ?>
                            </td>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>฿<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">รวมทั้งหมด</th>
                            <th>฿<?= number_format($totalPrice, 2) ?></th>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-end mt-4">
                    <!-- ปุ่ม Submit อยู่ใน Form -->
                    <button type="submit" class="btn btn-place-order btn-lg">ยืนยันการสั่งซื้อ</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>