<?php
    session_start();
    require 'config.php';
    // ตรวจสอบกำรล็อกอิน
    if (!isset($_SESSION['user_id'])) { // TODO: ใส่ session ของ user
    header("Location: login.php"); // TODO: หน้ำ login
    exit;
    }
    $user_id = $_SESSION['user_id']; // TODO: กำหนด user_id

    // -----------------------------
    // ดึงรายการสินค้าในตระกร้า 
    // -----------------------------
    $stmt = $conn->prepare("SELECT cart.cart_id, cart.quantity, products.product_name, products.price
    FROM cart
    JOIN products ON cart.product_id = products.product_id
    WHERE cart.user_id = ?");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // -----------------------------
    // เพิ่มสินค้าเข้าตะกร้า
    // -----------------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) { // TODO: product_id
        $product_id = $_POST['product_id']; // TODO: product_id
        $quantity = max(1, intval($_POST['quantity'] ?? 1));

        // ตรวจสอบว่าสินค้าอยู่ในตะกร้าแล้วหรือยัง
        $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        // TODO: ใส่ชื่อตารางตะกร้า
        $stmt->execute([$user_id, $product_id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($item) {
            // ถ้ามีแล้ว ให้เพิ่มจำนวน
            $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE cart_id = ?");
            // TODO: ชื่อตาราง, primary key ของตะกร้า
            $stmt->execute([$quantity, $item['cart_id']]);
        } else {
            // ถ้ายังไม่มี ให้เพิ่มใหม่
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $quantity]);
        }

        header("Location: cart.php"); // TODO: กลับมาที่ cart
        exit;
    }

    // -----------------------------
    // คำนวณราคารวม
    // -----------------------------
    $total = 0;
    foreach ($items as $item) {
        $total += $item['quantity'] * $item['price']; // TODO: quantity * price
    }

    // -----------------------------
    // ลบสินค้าออกจากตะกร้า
    // -----------------------------
    if (isset($_GET['remove'])) {
        $cart_id = $_GET['remove'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
        // TODO: ชื่อตะกร้าสินค้า, primary key
        $stmt->execute([$cart_id, $user_id]);
        header("Location: cart.php"); // TODO: กลับมาที่ cart
        exit;
}

            

?>



<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตะกร้าสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f4f4f4; color:#222; font-family:'Segoe UI',sans-serif;">

<div class="container mt-4 mb-5">

    <!-- หัวเรื่อง -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold" style="color:#111;">🛒 ตะกร้าสินค้า</h2>
        <a href="index.php" class="btn btn-sm btn-outline-dark">← กลับไปเลือกสินค้า</a>
    </div>

    <?php if (count($items) === 0): ?>
        <div class="alert alert-secondary text-center border-0 shadow-sm" style="background:#fff; color:#555;">
            ตะกร้าของคุณยังว่างอยู่
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered align-middle mb-3" style="background:#fff; border-color:#ccc;">
                <thead class="table-dark text-white">
                    <tr>
                        <th>ชื่อสินค้า</th>
                        <th class="text-center">จำนวน</th>
                        <th class="text-end">ราคาต่อหน่วย (บาท)</th>
                        <th class="text-end">ราคารวม (บาท)</th>
                        <th class="text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td class="text-center"><?= $item['quantity'] ?></td>
                        <td class="text-end"><?= number_format($item['price'], 2) ?></td>
                        <td class="text-end"><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        <td class="text-center">
                            <a href="cart.php?remove=<?= $item['cart_id'] ?>"class="btn btn-sm btn-outline-danger"style="border-color:#444; color:#444;"
                                onmouseover="this.style.backgroundColor='#444'; this.style.color='#fff';"
                                onmouseout="this.style.backgroundColor=''; this.style.color='#444';"
                                onclick="return confirm('คุณต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?')">
                                <i class="bi bi-trash"></i> ลบ
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <tr class="fw-bold">
                        <td colspan="3" class="text-end" style="color:#111;">รวมทั้งหมด:</td>
                        <td class="text-end" style="color:#111;"><?= number_format($total, 2) ?></td>
                        <td class="text-center" style="color:#111;">บาท</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-end">
            <a href="checkout.php" class="btn btn-dark btn-lg px-4 shadow-sm">
                ดำเนินการสั่งซื้อ
            </a>
        </div>
    <?php endif; ?>

</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</body>
</html>
