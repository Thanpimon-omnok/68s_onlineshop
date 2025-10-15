<?php
session_start();
// ตรวจสอบว่าผู้ใช้ล็อกอินมาอย่างถูกต้อง
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การสั่งซื้อสำเร็จ!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pastel-pink: #ffd1dc; --pastel-purple: #e6e6fa; --pastel-blue: #add8e6; --pastel-yellow: #ffffe0; --pastel-green: #f0fff0; --text-color: #555; --white: #ffffff; }
        body { font-family: 'Nunito', sans-serif; background: linear-gradient(135deg, var(--pastel-green), var(--pastel-blue)); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .success-container { background: var(--white); border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 3rem; text-align: center; max-width: 500px; }
        .success-icon { font-size: 4rem; color: var(--pastel-green); margin-bottom: 1rem; }
        h1 { color: #28a745; font-weight: 700; }
        .btn-continue { background: linear-gradient(45deg, var(--pastel-blue), var(--pastel-purple)); border: none; color: var(--white); font-weight: 700; border-radius: 10px; padding: 0.75rem 2rem; transition: transform 0.2s; }
        .btn-continue:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1>การสั่งซื้อสำเร็จ!</h1>
        <p class="text-muted">ขอบคุณสำหรับคำสั่งซื้อของคุณ เราจะดำเนินการจัดส่งสินค้าให้เร็็วเร็จ</p>
        <p class="text-muted">คุณสามารถติดตามสถานะการสั่งซื้อได้ที่หน้า "ประวัติการสั่งซื้อ"</p>
        <a href="orders.php" class="btn btn-continue">ดูประวัติการสั่งซื้อ</a>
    </div>
</body>
</html>