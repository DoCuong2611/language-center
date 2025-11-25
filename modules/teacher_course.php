<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền giáo viên
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$user = $_SESSION['user'] ?? null;
$user_id = $user['user_id'] ?? $user['id'] ?? null;

if (!$user_id) {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();

// Lấy teacher_id từ bảng teachers
$stmtTeacher = $conn->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
$stmtTeacher->bind_param("i", $user_id);
$stmtTeacher->execute();
$teacherResult = $stmtTeacher->get_result();
$teacher_row = $teacherResult->fetch_assoc();
$teacher_id = $teacher_row['teacher_id'] ?? null;
$stmtTeacher->close();

if (!$teacher_id) {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

// ==========================
// TRUY VẤN KHÓA HỌC CỦA GIÁO VIÊN
// ==========================
$sql = "
SELECT DISTINCT 
    cs.course_id,
    cs.course_name, 
    cs.description,
    (
        SELECT COUNT(*) 
        FROM classes 
        WHERE course_id = cs.course_id AND teacher_id = ?
    ) AS total_classes,
    (
        SELECT COUNT(*) 
        FROM enrollments e 
        JOIN classes c ON e.class_id = c.class_id
        WHERE c.teacher_id = ? AND c.course_id = cs.course_id
    ) AS total_students
FROM courses cs
JOIN classes c ON cs.course_id = c.course_id
WHERE c.teacher_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $teacher_id, $teacher_id, $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khóa học của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_teacher.php'; ?>

    <main class="main-content">
        <div class="container-fluid">

            <h2 class="mb-4">
                <i class="bi bi-book"></i> Danh sách khóa học bạn đang dạy
            </h2>

            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if ($result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Khóa học</th>
                                        <th>Mô tả</th>
                                        <th class="text-center">Số lớp đang dạy</th>
                                        <th class="text-center">Số học viên</th>
                                        <th class="text-center">Thao tác</th>
                                    </tr>
                                </thead>

                                <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['course_name']) ?></strong></td>

                                        <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>

                                        <td class="text-center">
                                            <?= $row['total_classes'] ?>
                                        </td>

                                        <td class="text-center">
                                            <?= $row['total_students'] ?>
                                        </td>

                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/modules/teacher_class.php?course_id=<?= $row['course_id'] ?>"
                                               class="btn btn-sm btn-info text-white">
                                                <i class="bi bi-eye"></i> Xem lớp
                                            </a>

                                            <a href="<?= BASE_URL ?>/modules/teacher_course_students.php?course_id=<?= $row['course_id'] ?>"
                                               class="btn btn-sm btn-success">
                                                <i class="bi bi-people"></i> Xem học viên
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> Bạn chưa được phân lớp giảng dạy nào.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
