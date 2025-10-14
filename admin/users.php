<?php
    
    require_once '../config.php';
    require_once 'auth_admin.php';

    // ลบสมาชิก
    if (isset($_GET['delete'])) {
        $user_id = $_GET['delete'];

        // ป้องกันลบตัวเอง
        if ($user_id != $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role = 'member'");
            $stmt->execute([$user_id]);
        }
        header("Location: users.php");
        exit;
    }

    // ดึงข้อมูลสมาชิก
    $stmt = $conn->prepare("SELECT * FROM users WHERE role = 'member' ORDER BY created_at DESC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการสมาชิก</title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CDN SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body style="background:linear-gradient(135deg,#fbe4ff,#fde6f5); font-family:'Segoe UI',sans-serif; min-height:100vh;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm" style="background:linear-gradient(90deg,#c77dff,#e0aaff);">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="index.php" style="font-size:1.3rem;">💜 Admin Panel</a>
            <div class="d-flex">
                <a href="index.php" class="btn btn-light btn-sm me-2 fw-semibold" style="color:#a74ac7; border:none;">← กลับหน้าหลัก</a>
                <a href="../logout.php" class="btn btn-sm fw-semibold" style="background:#d63384; border:none;">ออกจากระบบ</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0" style="color:#9d4edd;">👥 จัดการสมาชิก</h2>
            <span class="badge" style="background:#c77dff; font-size:0.9rem;">จำนวนสมาชิก: <?= count($users) ?></span>
        </div>

        <?php if (count($users) === 0): ?>
            <div class="alert text-center shadow-sm" style="background:#f7d6ff; color:#8e44ad; border:none;">ยังไม่มีสมาชิกในระบบ</div>
        <?php else: ?>
        <div class="card shadow-sm border-0" style="border-radius:12px; background:#fff0fa;">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" style="background:white; border-radius:10px; overflow:hidden;">
                        <thead style="background:linear-gradient(90deg,#c77dff,#d86cf3); color:white;">
                            <tr>
                                <th>ชื่อผู้ใช้</th> 
                                <th>ชื่อ - นามสกุล</th>
                                <th>อีเมล</th>
                                <th>วันที่สมัคร</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr style="transition:0.2s;">
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['full_name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= $user['created_at'] ?></td>
                            <td class="text-center">
                                <a href="edit_user.php?id=<?= $user['user_id'] ?>" 
                                    class="btn btn-sm fw-semibold" 
                                    style="background:#f8d7ff; color:#7b2cbf; border:none;">✏️ แก้ไข</a>
                                    <form action="delUser_Sweet.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="u_id" value="<?php echo $user['user_id']; ?>">
                                        <button type="button" class="delete-button btn btn-sm fw-semibold" 
                                        style="background:#f8bbd0; color:#a1005a; border:none;" 
                                        data-user-id="<?php echo $user['user_id']; ?>">🗑️ ลบ</button>
                                    </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="text-center text-muted py-3 mt-5 shadow-sm" style="background:#fdf2ff; color:#a4508b; font-weight:500;">
        &copy; 2025 ระบบผู้ดูแล | Thanpimon 💖
    </footer>

    <script>
        // ฟังก์ชันสำหรับแสดงกล่องยืนยัน SweetAlert2
        function showDeleteConfirmation(userId) {
                Swal.fire({
                title: 'คุณแน่ใจหรือไม่?',
                text: 'คุณจะไม่สามารถเรียกคืนข้อมูลกลับได้!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63384',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'ลบ',
                cancelButtonText: 'ยกเลิก',
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'delUser_Sweet.php';
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'u_id';
                    input.value = userId;
                    form.appendChild(input);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // แนบตัวตรวจจับเหตุการณ์คลิกกับปุ่มลบทั้งหมดที่มี class delete-button
        const deleteButtons = document.querySelectorAll('.delete-button');
        deleteButtons.forEach((button) => {
            button.addEventListener('click', () => {
            const userId = button.getAttribute('data-user-id');
            showDeleteConfirmation(userId);
            });
        });
    </script>

</body>  
</html>

