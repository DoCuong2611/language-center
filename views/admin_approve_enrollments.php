<?php
require_once __DIR__ . '/../modules/admin_approve_enrollments.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Duyệt Đăng Ký - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

    <main class="main-content">
        <div class="container">
            <h2 class="mb-4">Duyệt Đăng Ký Khóa Học</h2>

            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?></div>
            <?php elseif (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?></div>
            <?php endif; ?>

            <?php if (empty($pending_enrollments)): ?>
                <div class="alert alert-info">Không có đăng ký nào chờ duyệt.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Học viên</th>
                                <th>Email</th>
                                <th>Khóa học</th>
                                <th>Lớp</th>
                                <th>Giáo viên</th>
                                <!-- Ngày bắt đầu / kết thúc đã bị ẩn theo yêu cầu -->
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_enrollments as $e): ?>
                                <tr>
                                    <td><?= htmlspecialchars($e['student_name']) ?></td>
                                    <td><?= htmlspecialchars($e['student_email']) ?></td>
                                    <td><?= htmlspecialchars($e['course_name']) ?></td>
                                    <td><?= htmlspecialchars($e['class_name']) ?></td>
                                    <td><?= htmlspecialchars($e['teacher_name']) ?></td>
                                    <!-- Ngày bắt đầu và kết thúc đã bị loại bỏ -->
                                    <td>
                                        <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                    </td>
                                    <td>
                                        <form action="../handle/admin_approve_enrollment.php" method="POST" class="d-inline">
                                            <input type="hidden" name="enrollment_id" value="<?= intval($e['enrollment_id']) ?>">
                                            <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle"></i> Duyệt
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-circle"></i> Từ chối
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
