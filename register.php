<?php
// register.php
session_start();
require_once 'config.php'; // <--- เปลี่ยนจาก db.php เป็น config.php

 $errors = [];
 $username = $email = $full_name = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    // ตรวจสอบค่าว่าง
    if (empty($username)) $errors['username'] = 'กรุณากรอกชื่อผู้ใช้';
    if (empty($email)) $errors['email'] = 'กรุณากรอกอีเมล';
    if (empty($full_name)) $errors['full_name'] = 'กรุณากรอกชื่อ-นามสกุล';
    if (empty($password)) $errors['password'] = 'กรุณากรอกรหัสผ่าน';
    
    // ตรวจสอบรูปแบบอีเมล
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    // ตรวจสอบว่ารหัสผ่านตรงกัน
    if ($password !== $password_confirm) {
        $errors['password_confirm'] = 'รหัสผ่านไม่ตรงกัน';
    }

    // ตรวจสอบชื่อผู้ใช้และอีเมลซ้ำ
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors['duplicate'] = 'ชื่อผู้ใช้หรืออีเมลนี้มีผู้ใช้งานแล้ว';
        }
    }

    // ถ้าไม่มี error ให้บันทึกข้อมูล
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'member';

        $stmt = $pdo->prepare("INSERT INTO users (username, email, full_name, password, role) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$username, $email, $full_name, $hashed_password, $role])) {
            $_SESSION['success'] = "สมัครสมาชิกสำเร็จแล้ว! กรุณาเข้าสู่ระบบครับ 🎉";
            header("location: login.php");
            exit();
        } else {
            $errors['db_error'] = "เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - ร้านตุ๊กตาน่ารัก 🧸</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pastel-pink: #ffd1dc;
            --pastel-purple: #e6e6fa;
            --pastel-blue: #add8e6;
            --pastel-yellow: #ffffe0;
            --pastel-green: #f0fff0;
            --text-color: #555;
            --white: #ffffff;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, var(--pastel-pink), var(--pastel-purple));
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .register-container {
            background: var(--white);
            padding: 2.5rem 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .register-container h1 {
            color: #d17dd1;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }

        .register-container p {
            margin-bottom: 2rem;
            color: #888;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #777;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--pastel-pink);
            border-radius: 10px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d17dd1;
            box-shadow: 0 0 5px rgba(209, 125, 209, 0.5);
        }

        .error {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--pastel-pink), var(--pastel-blue));
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .link-to-login {
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }

        .link-to-login a {
            color: #d17dd1;
            text-decoration: none;
            font-weight: 600;
        }

        .link-to-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h1>🧸 สมัครสมาชิก</h1>
        <p>มาร่วมเป็นส่วนหนึ่งของเรา!</p>

        <?php if (isset($errors['duplicate'])): ?>
            <p class="error"><?php echo $errors['duplicate']; ?></p>
        <?php endif; ?>
        <?php if (isset($errors['db_error'])): ?>
            <p class="error"><?php echo $errors['db_error']; ?></p>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="form-group">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
                <span class="error"><?php echo $errors['username'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="email">อีเมล</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
                <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="full_name">ชื่อ-นามสกุล</label>
                <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                <span class="error"><?php echo $errors['full_name'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" name="password" id="password" required>
                <span class="error"><?php echo $errors['password'] ?? ''; ?></span>
            </div>
            <div class="form-group">
                <label for="password_confirm">ยืนยันรหัสผ่าน</label>
                <input type="password" name="password_confirm" id="password_confirm" required>
                <span class="error"><?php echo $errors['password_confirm'] ?? ''; ?></span>
            </div>
            <button type="submit" class="btn">สมัครสมาชิก</button>
        </form>
        <div class="link-to-login">
            มีบัญชีอยู่แล้วใช่ไหม? <a href="login.php">เข้าสู่ระบบเลย!</a>
        </div>
    </div>
</body>
</html>