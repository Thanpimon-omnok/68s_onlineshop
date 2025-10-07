<?php
    session_start(); //stsrt the session
    require_once 'config.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        //รับค่าจากฟอร์ม
        $usernameOremail = trim($_POST['username_or_email']);
        $password = $_POST['password'];



        //เอาค่าที่รับมาจากฟอร์ม ไปตรวจสอบว่ามีข้อมูลตรงกับใน dbหรือไม่
        $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $conn -> prepare($sql);
        $stmt -> execute([$usernameOremail, $usernameOremail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            if($user ['role'] === 'admin'){
                header("Location: admin/index.php");

            }else{
                header("Location: index.php");
            }
            exit();
        }else{
            $error = "ชื่อผู่ใช้หรือรหัสผ่านไม่ถูกต้อง";
        }

        
    }


?>


<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <style>
        /* สีของ placeholder */
        ::placeholder {
        color: #bfbfbf;   /* เทาอ่อน */
        opacity: 1;       /* ให้ชัด */
        }
    </style>

</head>

<body style="height:100vh; display:flex; justify-content:center; align-items:center; background-color:#f4f4f4; color:#e0e0e0; font-family:'Prompt',sans-serif;">

    <div style="background:#1e1e1e; padding:35px; border-radius:15px; box-shadow:0 0 20px rgba(255,255,255,0.1); width:100%; max-width:420px;">
    
        <!-- สมัครสมาชิกสำเร็จ -->
        <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
            <div class="alert alert-success text-center" style="border-radius:10px; background:#2e7d32; color:white; border:none;">
                ✅ สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ
            </div>
        <?php endif; ?>

        <!-- error -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center" style="border-radius:10px; background:#b71c1c; color:white; border:none;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- หัวข้อ -->
        <h2 class="text-center mb-3" style="color:white;">🔒 เข้าสู่ระบบ</h2>
        <p class="text-center mb-4" style="color:#b0b0b0;">กรอกชื่อผู้ใช้หรืออีเมล และรหัสผ่าน</p>

        <!-- ฟอร์ม -->
        <form method="post">
            <div class="mb-3">
                <label for="username_or_email" class="form-label" style="color:#ccc;">ชื่อผู้ใช้ หรืออีเมล</label>
                <input type="text" name="username_or_email" id="username_or_email"
                    class="form-control" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" required
                    style="border-radius:10px; background:#2c2c2c; border:1px solid #555; color:white; box-shadow:none; outline:none;">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label" style="color:#ccc;">รหัสผ่าน</label>
                <input type="password" name="password" id="password"
                    class="form-control" placeholder="********" required
                    style="border-radius:10px; background:#2c2c2c; border:1px solid #555; color:white;">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark btn-lg"
                    style="border-radius:10px; background:#333; border:none; transition:0.3s;"
                    onmouseover="this.style.background='#555';" onmouseout="this.style.background='#333';">
                    เข้าสู่ระบบ
                </button>

                <a href="register.php" class="btn btn-outline-light"
                    style="border-radius:10px; border-color:#999; color:#ccc; transition:0.3s;"
                    onmouseover="this.style.background='#999'; this.style.color='#000';"
                    onmouseout="this.style.background='transparent'; this.style.color='#ccc';">
                    สมัครสมาชิก
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
