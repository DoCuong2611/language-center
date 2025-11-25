<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;

if (!$user || $user['role'] !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();

/* Lấy course_id nếu có */
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// Lấy danh sách lớp mà giáo viên này dạy
$sql = "
    SELECT c.class_id, c.class_name, c.room, co.course_name,
        COUNT(CASE WHEN e.status = 'approved' THEN e.student_id END) AS total_students
    FROM classes c
    JOIN courses co ON c.course_id = co.course_id
    LEFT JOIN enrollments e ON c.class_id = e.class_id
    JOIN teachers t ON c.teacher_id = t.teacher_id
    WHERE t.user_id = ?";

if ($course_id > 0) {
    $sql .= " AND c.course_id = ?";
}

$sql .= "
    GROUP BY c.class_id
    ORDER BY c.class_name ASC
";

$stmt = $conn->prepare($sql);
if ($course_id > 0) {
    $stmt->bind_param("ii", $user['id'], $course_id);
} else {
    $stmt->bind_param("i", $user['id']);
}
$stmt->execute();
$result = $stmt->get_result();
$classes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lớp học của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
</head>
<body>
<?php include ROOT_PATH . '/includes/header.php'; ?>
<div class="dashboard-container">
    <?php include ROOT_PATH . '/includes/sidebar_teacher.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <h3 class="mb-4 text-primary"><i class="bi bi-building"></i> Lớp học bạn phụ trách</h3>

            <?php if (empty($classes)): ?>
                <div class="alert alert-info text-center">Bạn chưa được phân công dạy lớp nào.</div>
            <?php else: ?>
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Tên lớp</th>
                            <th>Khóa học</th>
                            <th>Phòng</th>
                            <th>Số học viên</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['class_name']) ?></td>
                                <td><?= htmlspecialchars($c['course_name']) ?></td>
                                <td><?= htmlspecialchars($c['room']) ?></td>
                                <td><?= $c['total_students'] ?></td>

                                <td class="text-center">
                                    <!-- XEM DANH SÁCH HỌC VIÊN -->
                                    <a href="<?= BASE_URL ?>/modules/teacher_student.php?class_id=<?= $c['class_id'] ?>"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-people"></i> Học viên
                                    </a>

                                    <!-- XEM LỊCH HỌC (Tự động lọc class_id) -->
                                    <a href="<?= BASE_URL ?>/modules/teacher_schedule.php?class_id=<?= $c['class_id'] ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-calendar-event"></i> Lịch học
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
