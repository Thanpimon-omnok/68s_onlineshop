<?php
    require_once 'config.php';
    session_start();

    $isLoggedIN = isset($_SESSION['user_id']);

    if (!isset($_GET['id'])) {
        header("Location: index.php");
        exit(); 
    }

    $product_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT p.*, c.category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        WHERE p.product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    //เตรียมรูป
    $img = !empty($product['image'])
            ? 'product_images/' . rawurlencode($product['image'])
            : 'product_images/no-image.jpeg';
?>


<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:linear-gradient(135deg,#fce4ec,#ede7f6); font-family:'Segoe UI',sans-serif;">

    <main class="container py-4">
        <a href="index.php" class="btn btn-outline-secondary mb-3" 
           style="border-color:#d1a1ff; color:#a25cff;">
           ← กลับหน้ารายการสินค้า
        </a>

        <section class="card shadow-sm border-0" 
                 style="border-radius:16px; background:#fff; 
                        box-shadow:0 4px 15px rgba(210,150,255,0.15);">
            <div class="row g-0">

                <!-- ส่วนแสดงภาพ -->
                <div class="col-md-5 d-flex align-items-center justify-content-center p-3" 
                     style="background:linear-gradient(145deg,#f8bbd0,#e1bee7); border-top-left-radius:16px; border-bottom-left-radius:16px;">
                    <img src="<?= htmlspecialchars($img) ?>"
                        alt="<?= htmlspecialchars($product['product_name']) ?>"
                        class="img-fluid rounded shadow-sm" 
                        style="max-height: 300px; border:4px solid #f3e5f5;">
                </div>

                <!-- ส่วนรายละเอียดสินค้า -->
                <div class="col-md-7">
                    <div class="card-body">
                        <h3 class="card-title fw-bold" 
                            style="color:#9c27b0; text-shadow:0 1px 2px rgba(156,39,176,0.2);">
                            <?= htmlspecialchars($product['product_name']) ?>
                        </h3>
                        <h6 class="text-muted mb-3" style="color:#ce93d8 !important;">
                            หมวดหมู่: <?= htmlspecialchars($product['category_name']) ?>
                        </h6>
                        
                        <p class="card-text text-secondary" style="color:#6a1b9a !important;">
                            <?= nl2br(htmlspecialchars($product['description'] ?? "ไม่มีรายละเอียดสินค้า")) ?>
                        </p>
                        
                        <p class="mt-3">
                            <strong>ราคา:</strong> 
                            <span class="h5" style="color:#d81b60;">
                                <?= number_format($product['price'], 2) ?> บาท
                            </span>
                        </p>
                        <p><strong>คงเหลือ:</strong> 
                            <span style="color:#7b1fa2;">
                                <?= htmlspecialchars($product['stock']) ?> ชิ้น
                            </span>
                        </p>

                        <?php if ($isLoggedIN): ?>
                            <form action="cart.php" method="post" class="d-flex align-items-center mt-4">
                                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                <label for="quantity" class="me-2" style="color:#9c27b0;">จำนวน:</label>
                                <input type="number" name="quantity" id="quantity" value="1" 
                                        min="1" max="<?= $product['stock'] ?>" required
                                        class="form-control w-25 me-3" 
                                        style="border-color:#ce93d8;">
                                <button type="submit" class="btn btn-success" 
                                        style="background-color:#ba68c8; border-color:#ba68c8;">
                                    เพิ่มในตะกร้า
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert mt-3 text-center" 
                                 style="background:#f3e5f5; color:#6a1b9a; border:none;">
                                💜 กรุณาเข้าสู่ระบบเพื่อสั่งซื้อสินค้า 💜
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
</html>

