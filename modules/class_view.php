<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

$class_id = $_GET['class_id'] ?? null;
if (!$class_id) die("Thiếu ID lớp học");

$stmt = $conn->prepare("SELECT cl.*, t.teacher_name FROM classes cl LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id WHERE cl.class_id = ?");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$class = $stmt->get_result()->fetch_assoc();
if (!$class) die("Không tìm thấy lớp học");

$students = $conn->prepare("SELECT s.* FROM students s INNER JOIN enrollments e ON s.student_id = e.student_id INNER JOIN classes cl ON e.class_id = cl.class_id WHERE cl.class_id = ?");
// Chỉ lấy học viên đã được admin duyệt vào lớp
$students = $conn->prepare("SELECT s.* FROM students s INNER JOIN enrollments e ON s.student_id = e.student_id INNER JOIN classes cl ON e.class_id = cl.class_id WHERE cl.class_id = ? AND e.status = 'approved'");
// Join thêm bảng users để lấy email từ users.email
$students = $conn->prepare("SELECT s.*, u.email FROM students s INNER JOIN enrollments e ON s.student_id = e.student_id INNER JOIN classes cl ON e.class_id = cl.class_id INNER JOIN users u ON s.user_id = u.user_id WHERE cl.class_id = ? AND e.status = 'approved'");
$students->bind_param("i", $class_id);
$students->execute();
$listStudents = $students->get_result();

// Tính tổng số học viên
$total_students = $listStudents->num_rows;

$schedule = $conn->prepare("SELECT * FROM schedules WHERE class_id = ? ORDER BY schedule_date");
$schedule->bind_param("i", $class_id);
$schedule->execute();
$schedules = $schedule->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết lớp học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
<?php
include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex">
<?php
include __DIR__ . '/../includes/sidebar_admin.php';
?>

<div class="container-fluid p-4">

    <h2>Thông tin lớp học: <?= htmlspecialchars($class['class_name']) ?></h2>
    <a href="course_view.php?course_id=<?= $class['course_id'] ?>" class="btn btn-secondary mb-3">← Quay lại khóa học</a>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" role="alert">
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Thông tin lớp -->
    <div class="card mb-4">
        <div class="card-header"><strong>Thông tin lớp</strong></div>
        <div class="card-body">
            <p><strong>Tên lớp:</strong> <?= htmlspecialchars($class['class_name']) ?></p>
            <p><strong>Giáo viên phụ trách:</strong> <?= htmlspecialchars($class['teacher_name'] ?? 'Chưa gán') ?></p>
            <p><strong>Tổng số học viên:</strong> <?= $total_students ?></p>
        </div>
    </div>

    <!-- Danh sách học viên -->
    <div class="card mb-4">
        <div class="card-header"><strong>Danh sách học viên</strong></div>
        <div class="card-body">

            <?php if ($listStudents->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>SĐT</th>
                            <th>Địa chỉ</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($sv = $listStudents->fetch_assoc()): ?>
                        <tr>
                            <td><?= $sv['student_id'] ?></td>
                            <td><?= htmlspecialchars($sv['student_name'] ?? $sv['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sv['email'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sv['phone'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sv['address'] ?? '') ?></td>
                            <td>
                                <a class="btn btn-danger btn-sm" onclick="return confirm('Xóa học viên khỏi lớp?')" href="../handle/class_handle.php?action=remove_student&class_id=<?= $class_id ?>&student_id=<?= $sv['student_id'] ?>">Xóa</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Chưa có học viên nào.</p>
            <?php endif; ?>

        </div>
    </div>

    <!-- Thời khóa biểu -->
    <div class="card mb-4">
        <div class="card-header"><strong>Thời khóa biểu</strong></div>
        <div class="card-body">

            <?php if ($schedules->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Giờ bắt đầu</th>
                            <th>Giờ kết thúc</th>
                            <th>Phòng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($sc = $schedules->fetch_assoc()): 
                            // Format date DD/MM/YYYY
                            $date_obj = DateTime::createFromFormat('Y-m-d', $sc['schedule_date'] ?? '');
                            $formatted_date = $date_obj ? $date_obj->format('d/m/Y') : $sc['schedule_date'];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($formatted_date) ?></td>
                            <td><?= htmlspecialchars($sc['start_time'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sc['end_time'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sc['room'] ?? '') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Chưa có thời khóa biểu.</p>
            <?php endif; ?>

        </div>
    </div>

</div>
</div>
</body>
</html>

