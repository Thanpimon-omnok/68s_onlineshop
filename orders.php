<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ดึงประวัติคำสั่งซื้อของผู้ใช้คนนี้
 $stmt = $pdo->prepare("
    SELECT o.*, s.shipping_status 
    FROM orders o 
    LEFT JOIN shipping s ON o.order_id = s.order_id 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
");
 $stmt->execute([$_SESSION['user_id']]);
 $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการสั่งซื้อ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pastel-pink: #ffd1dc; --pastel-purple: #e6e6fa; --pastel-blue: #add8e6; --pastel-yellow: #ffffe0; --pastel-green: #f0fff0; --text-color: #555; --white: #ffffff; }
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, var(--pastel-yellow), var(--pastel-green)); min-height: 100vh; }
        .navbar { background: linear-gradient(90deg, var(--pastel-pink), var(--pastel-purple)) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand, .nav-link { color: var(--white) !important; font-weight: 600; }
        .orders-container { background: var(--white); border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 2rem; margin-top: 2rem; }
        .order-card { border: 1px solid #eee; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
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
        <div class="orders-container">
            <h2 class="mb-4">📦 ประวัติการสั่งซื้อ</h2>
            <?php if (empty($orders)): ?>
                <p class="text-center">คุณยังไม่เคยสั่งซื้อสินค้า</p>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <h5>คำสั่งซื้อ #<?= $order['order_id'] ?></h5>
                        <p><strong>วันที่สั่งซื้อ:</strong> <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></p>
                        <p><strong>สถานะ:</strong> <span class="badge bg-info"><?= ucfirst($order['status']) ?></span></p>
                        <p><strong>สถานะการจัดส่ง:</strong> <span class="badge bg-secondary"><?= ucfirst(str_replace('_', ' ', $order['shipping_status'])) ?></span></p>
                        <p><strong>ยอดรวม:</strong> ฿<?= number_format($order['total_amount'], 2) ?></p>
                        
                        <hr>
                        <h6>รายการสินค้า:</h6>
                        <ul class="list-group list-group-flush">
                            <?php 
                            // ดึงรายการสินค้าของคำสั่งซื้อนี้
                            $stmt_items = $pdo->prepare("
                                SELECT oi.quantity, oi.price, p.product_name, p.image
                                FROM order_items oi
                                JOIN products p ON oi.product_id = p.product_id
                                WHERE oi.order_id = ?
                            ");
                            $stmt_items->execute([$order['order_id']]);
                            $orderItems = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($orderItems as $item):
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <?php 
                                        // Path สำหรับไฟล์ในโฟลเดอร์หลักคือ product_images/
                                        $imageName = htmlspecialchars($item['image']);
                                        $imagePath = 'product_images/' . $imageName;
                                        $placeholderPath = 'https://via.placeholder.com/40x40/ffd1dc/9d4edd?text=No+Image';

                                        if (!empty($imageName) && file_exists($imagePath)) {
                                            echo '<img src="' . $imagePath . '" width="40" height="40" class="rounded me-2" alt="' . htmlspecialchars($item['product_name']) . '">';
                                        } else {
                                            echo '<img src="' . $placeholderPath . '" width="40" height="40" class="rounded me-2" alt="' . htmlspecialchars($item['product_name']) . '">';
                                        }
                                        ?>
                                        <span><?= htmlspecialchars($item['product_name']) ?> x <?= $item['quantity'] ?></span>
                                    </div>
                                    <span>฿<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>