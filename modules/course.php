<?php
// modules/course.php

require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

// Khởi tạo kết nối database và kiểm tra quyền admin
$conn = getDbConnection();
checkAdminAuth();

// Kiểm tra tên cột thực tế trong bảng `courses`
$colRes = $conn->query("SHOW COLUMNS FROM courses");
$cols = [];
if ($colRes) {
    while ($cr = $colRes->fetch_assoc()) {
        $cols[] = $cr['Field'];
    }
}

// Tính toán thống kê
$stats = [];

// Tổng khóa học
$total_courses = $conn->query("SELECT COUNT(*) as cnt FROM courses");
$stats['courses'] = $total_courses->fetch_assoc()['cnt'] ?? 0;

// Tổng lớp học
$total_classes = $conn->query("SELECT COUNT(*) as cnt FROM classes");
$stats['classes'] = $total_classes->fetch_assoc()['cnt'] ?? 0;

// Tổng học viên (dựa trên enrollments)
$total_students = $conn->query("SELECT COUNT(*) as cnt FROM enrollments");
$stats['students'] = $total_students->fetch_assoc()['cnt'] ?? 0;

// Xây dựng truy vấn danh sách khóa học + số lượng lớp học
$countSub = "(SELECT COUNT(*) FROM classes cl WHERE cl.course_id = c.course_id)";
$sql = "SELECT c.*, $countSub AS total_classes
    FROM courses c
    ORDER BY c.course_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Khóa học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
    <style>.table th, .table td { vertical-align: middle; }</style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="d-flex">
        <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>
        <div class="container-fluid p-4">

            <h4 class="text-primary mb-3"><i class="bi bi-journal-text"></i> Quản lý Khóa học</h4>

            <!-- Thống kê -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title"><?= $stats['courses'] ?></h5>
                                <p class="card-text mb-0">Tổng khóa học</p>
                            </div>
                            <div class="fs-2"><i class="bi bi-book"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success">
                        <div class="card-body d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title"><?= $stats['classes'] ?></h5>
                                <p class="card-text mb-0">Tổng lớp học</p>
                            </div>
                            <div class="fs-2"><i class="bi bi-people"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-info">
                        <div class="card-body d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title"><?= $stats['students'] ?></h5>
                                <p class="card-text mb-0">Học viên đăng ký</p>
                            </div>
                            <div class="fs-2"><i class="bi bi-person"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <a class="btn btn-success btn-lg mb-3 float-end" href="course_form.php">+ Thêm khóa học</a>
            <div class="clearfix"></div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Tên khóa học</th>
                            <th>Trạng thái</th>
                            <th>Số lượng lớp học</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0):
                                while ($r = $result->fetch_assoc()):
                                        $status = $r['status'] ?? '';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['course_id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['course_name'] ?? '') ?></td>
                            <td>
                                <?php if ($status === 'Đang mở lớp'): ?>
                                        <span class="badge bg-success">Đang mở lớp</span>
                                <?php elseif ($status === 'Đã bắt đầu'): ?>
                                        <span class="badge bg-warning">Đã bắt đầu</span>
                                <?php elseif ($status !== ''): ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($status) ?></span>
                                <?php else: ?>
                                        <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($r['total_classes'] ?? 0) ?></td>
                            <td>
                                <a class="btn btn-info btn-sm" href="course_view.php?course_id=<?= urlencode($r['course_id'] ?? '') ?>">Xem</a>
                                <a class="btn btn-warning btn-sm" href="course_form.php?course_id=<?= urlencode($r['course_id'] ?? '') ?>">Sửa</a>
                                <a class="btn btn-danger btn-sm" onclick="return confirm('Xoá khóa học?')" href="../handle/course_handle.php?delete=<?= urlencode($r['course_id'] ?? '') ?>">Xoá</a>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Chưa có khóa học nào.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>
