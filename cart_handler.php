<?php
session_start();
require_once 'config.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อน']);
    exit;
}

 $action = $_POST['action'] ?? '';
 $product_id = (int)($_POST['product_id'] ?? 0);
 $quantity = (int)($_POST['quantity'] ?? 1);

if ($action === 'add') {
    // ตรวจสอบว่าสินค้ามีอยู่จริง
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'ไม่พบสินค้านี้']);
        exit;
    }

    // ตรวจสอบว่ามีสินค้านี้ในตะกร้าแล้วหรือไม่
    $stmt = $pdo->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
    $cartItem = $stmt->fetch();

    if ($cartItem) {
        // ถ้ามีแล้ว ให้เพิ่มจำนวน
        $newQuantity = $cartItem['quantity'] + $quantity;
        if ($newQuantity > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'สินค้าในคลังไม่เพียงพอ']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$newQuantity, $_SESSION['user_id'], $product_id]);
    } else {
        // ถ้ายังไม่มี ให้เพิ่มใหม่
        if ($quantity > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'สินค้าในคลังไม่เพียงพอ']);
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $product_id, $quantity]);
    }

    echo json_encode(['success' => true]);
} elseif ($action === 'update') {
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
    echo json_encode(['success' => true]);
} elseif ($action === 'remove') {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
    echo json_encode(['success' => true]);
}
?>