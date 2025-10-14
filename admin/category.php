<?php
session_start();
require_once '../config.php'; // 🔹 ปรับ path ให้ตรงกับโปรเจกต์ของคุณ

// ✅ เพิ่มหมวดหมู่
if (isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->execute([$name]);
        $_SESSION['success'] = "เพิ่มหมวดหมู่ใหม่เรียบร้อยแล้ว!";
    } else {
        $_SESSION['error'] = "กรุณากรอกชื่อหมวดหมู่!";
    }
    header("Location: category.php");
    exit;
}

// ✅ แก้ไขชื่อหมวดหมู่
if (isset($_POST['update_category'])) {
    $id = (int)$_POST['category_id'];
    $new_name = trim($_POST['new_name']);
    if ($new_name !== '') {
        $stmt = $conn->prepare("UPDATE categories SET category_name = ? WHERE category_id = ?");
        $stmt->execute([$new_name, $id]);
        $_SESSION['success'] = "แก้ไขชื่อหมวดหมู่เรียบร้อยแล้ว!";
    } else {
        $_SESSION['error'] = "กรุณากรอกชื่อใหม่!";
    }
    header("Location: category.php");
    exit;
}

// ✅ ลบหมวดหมู่
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "ลบหมวดหมู่เรียบร้อยแล้ว!";
    header("Location: category.php");
    exit;
}

// ✅ ดึงข้อมูลหมวดหมู่ทั้งหมด
$stmt = $conn->query("SELECT * FROM categories ORDER BY category_id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการหมวดหมู่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-4" style="background:#f8f9fa;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color:#2c3e50;">
            <i class="bi bi-tags-fill me-2" style="color:#a64aff;"></i> จัดการหมวดหมู่สินค้า
        </h2>
        <a href="index.php" class="btn btn-secondary" 
           style="border-radius:8px; background:#d18aff; color:#fff; border:none;">
            <i class="bi bi-arrow-left-circle me-1"></i> กลับหน้าผู้ดูแล
        </a>
    </div>

    <!-- แสดงข้อความ error -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger shadow-sm" style="border-radius:8px; background:#ff66b3; color:#fff;">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- แสดงข้อความ success -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success shadow-sm" style="border-radius:8px; background:#d18aff; color:#fff;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- ฟอร์มเพิ่มหมวดหมู่ -->
    <form method="post" class="row g-3 mb-4 shadow-sm p-3" style="border-radius:8px; background:#fff;">
        <div class="col-md-6">
            <input type="text" name="category_name" class="form-control" placeholder="ชื่อหมวดหมู่ใหม่" required
                   style="border-color:#a64aff;">
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_category" class="btn btn-primary w-100" 
                    style="border-radius:8px; background:#a64aff; border:none; color:#fff;">
                <i class="bi bi-plus-circle me-1"></i> เพิ่มหมวดหมู่
            </button>
        </div>
    </form>

    <h5 class="mb-3" style="color:#2c3e50;">รายการหมวดหมู่</h5>
    <div class="table-responsive shadow-sm" style="border-radius:8px; overflow:hidden;">
        <table class="table table-bordered table-hover m-0 text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ชื่อหมวดหมู่</th>
                    <th>แก้ไขชื่อ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['category_name']) ?></td>
                    <td>
                        <form method="post" class="d-flex justify-content-center align-items-center">
                            <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                            <input type="text" name="new_name" class="form-control me-2" placeholder="ชื่อใหม่" required
                                   style="border-color:#a64aff;">
                            <button type="submit" name="update_category" class="btn btn-warning btn-sm" 
                                    style="border-radius:8px; background:#ff80bf; border:none; color:#fff;">
                                <i class="bi bi-pencil-square"></i> แก้ไข
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="category.php?delete=<?= $cat['category_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           style="border-radius:8px; background:#ff66b3; border:none; color:#fff;"
                           onclick="return confirm('คุณต้องการลบหมวดหมู่นี้หรือไม่?')">
                           <i class="bi bi-trash"></i> ลบ
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <footer class="text-center mt-4 mb-2" style="color:gray; font-size:14px;">
        © 2025 ระบบผู้ดูแล | Thanpimon
    </footer>

</body>
</html>
