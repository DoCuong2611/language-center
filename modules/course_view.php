<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

// Lấy ID khóa học
$id = $_GET['course_id'] ?? null;
if (!$id) die("Thiếu ID khóa học");

// Lấy thông tin khóa học
$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
if (!$course) die("Khóa học không tồn tại");

// Lấy tổng số lớp học
$countClasses = $conn->prepare("SELECT COUNT(*) AS total_classes FROM classes WHERE course_id = ?");
$countClasses->bind_param("i", $id);
$countClasses->execute();
$totalClasses = $countClasses->get_result()->fetch_assoc()['total_classes'];

// Lấy tổng số học viên trong toàn bộ khóa
$countStudents = $conn->prepare("
    SELECT COUNT(*) AS total_students
    FROM enrollments e
    INNER JOIN classes cl ON e.class_id = cl.class_id
    WHERE cl.course_id = ?
");
$countStudents->bind_param("i", $id);
$countStudents->execute();
$totalStudents = $countStudents->get_result()->fetch_assoc()['total_students'];

// Lấy danh sách lớp
$classes = $conn->prepare("
    SELECT cl.*, t.teacher_name
    FROM classes cl
    LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE cl.course_id = ?
");
$classes->bind_param("i", $id);
$classes->execute();
$classList = $classes->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết khóa học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex">
<?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

<div class="container-fluid p-4">

    <h2>Thông tin chi tiết khóa học</h2>
    <a href="course.php" class="btn btn-secondary mb-3">← Quay lại</a>

    <!-- Thông tin khóa học -->
    <div class="card mb-4">
        <div class="card-header"><strong>Thông tin khóa học</strong></div>
        <div class="card-body">

            <p><strong>Tên khóa học:</strong> <?= htmlspecialchars($course['course_name']) ?></p>
            <p><strong>Thời lượng:</strong> <?= htmlspecialchars($course['duration']) ?> buổi</p>
            <p><strong>Trạng thái:</strong> <?= htmlspecialchars($course['status']) ?></p>

            <p><strong>Tổng số lớp học:</strong> <?= $totalClasses ?></p>
            <p><strong>Tổng số học viên:</strong> <?= $totalStudents ?></p>

        </div>
    </div>

    <!-- Danh sách lớp học -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
            <strong>Danh sách lớp học</strong>
            <a href="class_form.php?course_id=<?= $id ?>" class="btn btn-primary btn-sm">+ Thêm lớp học</a>
        </div>

        <div class="card-body">

            <?php if ($classList->num_rows > 0): ?>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID Lớp</th>
                            <th>Tên lớp</th>
                            <th>Giáo viên</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($cl = $classList->fetch_assoc()): ?>
                        <tr>
                            <td><?= $cl['class_id'] ?></td>
                            <td><?= htmlspecialchars($cl['class_name']) ?></td>
                            <td><?= htmlspecialchars($cl['teacher_name'] ?? 'Chưa gán') ?></td>
                            <td>
                                <a href="class_view.php?class_id=<?= $cl['class_id'] ?>" class="btn btn-info btn-sm">Xem</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php else: ?>

                <p>Chưa có lớp học nào.  
                    <a href="class_form.php?course_id=<?= $id ?>">Thêm lớp học</a>
                </p>

            <?php endif; ?>

        </div>
    </div>

</div>
