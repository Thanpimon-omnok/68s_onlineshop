<?php
    session_start();
    require 'config.php';
    require 'function.php';

    // ตรวจสอบการล็อกอิน
    if (!isset($_SESSION['user_id'])) { // ตรวจสอบว่ามี session ของ user
        header("Location: login.php"); // ถ้าไม่มีให้ไปหน้า login
        exit;
    }
    $user_id = $_SESSION['user_id']; // กำหนด user_id

    // ดึงคำสั่งซื้อ ของผู้ใช้
    // -----------------------------
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ประวัติการสั่งซื้อ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body style="background-color:#f4f4f4; color:#222; font-family:'Segoe UI',sans-serif;">

<div class="container mt-4 mb-5">

    <!-- หัวเรื่อง -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold" style="color:#111;">📦 ประวัติการสั่งซื้อ</h2>
        <a href="index.php" class="btn btn-sm btn-outline-dark">← กลับหน้าหลัก</a>
    </div>

    <?php if (isset($_GET['secondary'])): ?>
        <div class="alert alert-success border-0 shadow-sm" style="background:#e6e6e6; color:#111;">
            ✅ ทำรายการสั่งซื้อเรียบร้อยแล้ว
        </div>
    <?php endif; ?>

    <?php if (count($orders) === 0): ?>
        <div class="alert alert-secondary text-center border-0 shadow-sm" style="background:#fff; color:#555;">
            คุณยังไม่เคยสั่งซื้อสินค้า
        </div>
    <?php else: ?>

    <?php foreach ($orders as $order): ?>
    <div class="card shadow-sm mb-4 border-0" style="background:#fff; border-radius:.5rem;">
        <div class="card-header text-white d-flex justify-content-between flex-wrap" style="background:#111; border-radius:.5rem .5rem 0 0;">
            <div>
                <strong>รหัสคำสั่งซื้อ:</strong> #<?= $order['order_id'] ?>
            </div>
            <div>
                <strong>วันที่:</strong> <?= $order['order_date'] ?> |
                <strong>สถานะ:</strong> <?= ucfirst($order['status']) ?>
            </div>
        </div>

        <div class="card-body">
            <ul class="list-group list-group-flush mb-3">
                <?php foreach (getOrderItems($conn, $order['order_id']) as $item): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center" 
                    style="background:#fff; border-color:#ddd;">
                    <div>
                        <?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?>
                    </div>
                    <div style="color:#444;">
                        <?= number_format($item['price'] * $item['quantity'], 2) ?> บาท
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>

            <p class="fw-bold text-end mb-2" style="color:#111;">
                รวมทั้งหมด: <?= number_format($order['total_amount'], 2) ?> บาท
            </p>

            <?php $shipping = getShippingInfo($conn, $order['order_id']); ?>
            <?php if ($shipping): ?>
            <div class="border-top pt-2 mt-3" style="border-color:#ddd;">
                <p class="mb-1"><strong>📍 ที่อยู่จัดส่ง:</strong> 
                    <?= htmlspecialchars($shipping['address']) ?>, 
                    <?= htmlspecialchars($shipping['city']) ?> 
                    <?= $shipping['postal_code'] ?>
                </p>
                <p class="mb-1"><strong>🚚 สถานะการจัดส่ง:</strong> <?= ucfirst($shipping['shipping_status']) ?></p>
                <p class="mb-0"><strong>📞 เบอร์โทร:</strong> <?= htmlspecialchars($shipping['phone']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>