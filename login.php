<?php
// login.php
session_start();
require_once 'config.php'; // ตรวจสอบให้แน่ใจว่า path ถูกต้อง

 $errors = [];

// แสดงข้อความสำเร็จจากหน้า register ถ้ามี
if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors['login'] = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // เข้าสู่ระบบสำเร็จ
            session_regenerate_id();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            // --- ส่วนที่แก้ไข: ตรวจสอบสิทธิ์และ redirect ตาม role ---
            if ($user['role'] === 'admin') {
                // ถ้าเป็น admin ให้ไปที่หน้าแผงควบคุม
                header("location: admin/index.php");
            } else {
                // ถ้าเป็น member หรือ role อื่นๆ ให้ไปที่หน้าแรกของเว็บ
                header("location: index.php");
            }
            exit();
            // --- สิ้นสุดส่วนที่แก้ไข ---

        } else {
            $errors['login'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ร้านตุ๊กตาน่ารัก 🧸</title>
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
            background: linear-gradient(135deg, var(--pastel-blue), var(--pastel-green));
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .login-container {
            background: var(--white);
            padding: 2.5rem 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container h1 {
            color: #6a9bd1;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }

        .login-container p {
            margin-bottom: 2rem;
            color: #888;
        }
        
        .success-message {
            background-color: var(--pastel-green);
            color: #3c763d;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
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
            border: 2px solid var(--pastel-blue);
            border-radius: 10px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #6a9bd1;
            box-shadow: 0 0 5px rgba(106, 155, 209, 0.5);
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
            background: linear-gradient(45deg, var(--pastel-blue), var(--pastel-purple));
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

        .link-to-register {
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }

        .link-to-register a {
            color: #6a9bd1;
            text-decoration: none;
            font-weight: 600;
        }

        .link-to-register a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🎀 เข้าสู่ระบบ</h1>
        <p>ยินดีต้อนรับกลับมา!</p>

        <?php if (isset($success_message)): ?>
            <p class="success-message"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <?php if (isset($errors['login'])): ?>
            <p class="error"><?php echo $errors['login']; ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">ชื่อผู้ใช้</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn">เข้าสู่ระบบ</button>
        </form>
        <div class="link-to-register">
            ยังไม่มีบัญชีใช่ไหม? <a href="register.php">สมัครเลย!</a>
        </div>
    </div>
</body>
</html>