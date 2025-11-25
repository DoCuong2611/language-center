<?php
require_once __DIR__ . '/../modules/student_register_course.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký khóa học - FIT Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_student.php'; ?>

    <main class="main-content">
        <div class="container">
            <h2 class="mb-4">Đăng kí khóa học</h2>

            <!-- THÔNG BÁO -->
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- DANH SÁCH KHÓA HỌC CÓ THỂ ĐĂNG KÝ -->
            <?php if (empty($available_classes)): ?>
                <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Không có lớp nào để đăng ký.</div>
            <?php else: ?>
                <div class="card mb-4">
                    <div class="card-header"><i class="bi bi-table me-1"></i> Danh sách khóa học có sẵn</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tên lớp</th>
                                        <th>Khóa học</th>
                                        <th>Giáo viên</th>
                                        <th>Phòng</th>
                                        <th>Thời lượng</th>
                                        <th>Mô tả</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($available_classes as $class): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                                            <td><?= htmlspecialchars($class['course_name']) ?></td>
                                            <td><?= htmlspecialchars($class['teacher_name']) ?></td>
                                            <td><?= htmlspecialchars($class['room']) ?></td>
                                            <td><?= htmlspecialchars($class['duration']) ?></td>
                                            <td><?= htmlspecialchars($class['description']) ?></td>
                                            <td>
                                                <?php
                                                    $status = $class['class_status'] ?? $class['course_status'] ?? '';
                                                    if ($status === 'Đã kết thúc') {
                                                        echo '<span class="badge bg-secondary">Đã kết thúc</span>';
                                                    } elseif ($status === 'Đã bắt đầu') {
                                                        echo '<span class="badge bg-info text-dark">Đã bắt đầu</span>';
                                                    } else {
                                                        echo '<span class="badge bg-success">Chưa bắt đầu</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($status === 'Đã kết thúc' || $status === 'Đã bắt đầu'): ?>
                                                    <button class="btn btn-secondary btn-sm" disabled><i class="bi bi-x-circle"></i> Không thể đăng ký</button>
                                                <?php else: ?>
                                                    <form action="../handle/student_register_course.php" method="POST">
                                                        <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            <i class="bi bi-plus-circle"></i> Đăng ký
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ĐANG CHỜ DUYỆT -->
            <?php if (!empty($pending_classes)): ?>
                <div class="card mb-4">
                    <div class="card-header bg-warning"><i class="bi bi-hourglass-split me-2"></i> Đang chờ duyệt</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tên lớp</th>
                                        <th>Khóa học</th>
                                        <th>Giáo viên</th>
                                        <th>Thời lượng</th>
                                        <th>Mô tả</th>
                                        <th>Trạng thái</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pending_classes as $class): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                                            <td><?= htmlspecialchars($class['course_name']) ?></td>
                                            <td><?= htmlspecialchars($class['teacher_name']) ?></td>
                                            <td><?= htmlspecialchars($class['duration']) ?></td>
                                            <td><?= htmlspecialchars($class['description']) ?></td>
                                            <td><span class="badge bg-warning text-dark">Chờ duyệt</span></td>
                                            <td>
                                                <form action="../handle/student_courses.php" method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy đăng ký này?');">
                                                    <input type="hidden" name="class_id" value="<?= htmlspecialchars($class['class_id']) ?>">
                                                    <button type="submit" name="cancel_course" class="btn btn-sm btn-danger">Hủy</button>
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

            <!-- KHÓA HỌC ĐÃ ĐƯỢC DUYỆT (ĐANG HỌC) -->
            <?php if (!empty($approved_classes)): ?>
                <div class="card mb-4">
                    <div class="card-header bg-success text-white"><i class="bi bi-check2-circle me-2"></i> Khóa học đang tham gia</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tên lớp</th>
                                        <th>Khóa học</th>
                                        <th>Giáo viên</th>
                                        <th>Thời lượng</th>
                                        <th>Mô tả</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($approved_classes as $class): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                                            <td><?= htmlspecialchars($class['course_name']) ?></td>
                                            <td><?= htmlspecialchars($class['teacher_name']) ?></td>
                                            <td><?= htmlspecialchars($class['duration']) ?></td>
                                            <td><?= htmlspecialchars($class['description']) ?></td>
                                            <td>
                                                <?php
                                                    $status = $class['course_status'] ?? '';
                                                    if ($status === 'Đã kết thúc') {
                                                        echo '<span class="badge bg-secondary">Đã kết thúc</span>';
                                                    } elseif ($status === 'Đã bắt đầu') {
                                                        echo '<span class="badge bg-info text-dark">Đã bắt đầu</span>';
                                                    } else {
                                                        echo '<span class="badge bg-success">Đang mở lớp</span>';
                                                    }
                                                ?>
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
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
