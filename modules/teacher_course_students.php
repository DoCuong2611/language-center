<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$user_id = $user['user_id'] ?? $user['id'] ?? null;

if (!$user || ($user['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();

/* Lấy teacher_id */
$sqlTeacher = "SELECT teacher_id FROM teachers WHERE user_id = ?";
$stmtTeacher = $conn->prepare($sqlTeacher);
$stmtTeacher->bind_param("i", $user_id);
$stmtTeacher->execute();
$stmtTeacher->bind_result($teacher_id);
$stmtTeacher->fetch();
$stmtTeacher->close();

if (!$teacher_id) {
    die("Lỗi: Hồ sơ giáo viên chưa được thiết lập.");
}

/* Lấy course_id */
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

if ($course_id <= 0) {
    die("Vui lòng chọn khóa học.");
}

/* Xác minh giáo viên có quyền xem khóa học này */
$sql = "SELECT course_name FROM courses WHERE course_id = ? AND course_id IN 
        (SELECT DISTINCT course_id FROM classes WHERE teacher_id = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $course_id, $teacher_id);
$stmt->execute();
$stmt->bind_result($course_name);
$hasCourse = $stmt->fetch();
$stmt->close();

if (!$hasCourse) {
    die("Bạn không có quyền xem khóa học này.");
}

/* Tìm kiếm */
$q = trim($_GET['q'] ?? '');

/* Lấy danh sách học viên của khóa học này */
$sql2 = "
    SELECT 
        st.student_id, st.student_name, st.phone, u.email,
        e.enrollment_id,
        cl.class_name,
        g.speaking, g.listening, g.writing, g.overall
    FROM enrollments e
    JOIN students st ON st.student_id = e.student_id
    JOIN users u ON u.user_id = st.user_id
    JOIN classes cl ON cl.class_id = e.class_id
    LEFT JOIN grades g ON g.enrollment_id = e.enrollment_id
    WHERE cl.course_id = ? AND cl.teacher_id = ?";

if ($q !== '') {
    $sql2 .= " AND st.student_name LIKE ?";
}

$sql2 .= " ORDER BY st.student_name ASC";

$stmt2 = $conn->prepare($sql2);
if ($q !== '') {
    $like = "%" . $q . "%";
    $stmt2->bind_param("iis", $course_id, $teacher_id, $like);
} else {
    $stmt2->bind_param("ii", $course_id, $teacher_id);
}

$stmt2->execute();
$stmt2->bind_result(
    $s_id, $s_name, $s_phone, $s_email,
    $enroll_id,
    $class_name,
    $g_speaking, $g_listening, $g_writing, $g_overall
);

$students_arr = [];
while ($stmt2->fetch()) {
    $students_arr[] = [
        'student_id' => $s_id,
        'student_name' => $s_name,
        'phone' => $s_phone,
        'email' => $s_email,
        'enrollment_id' => $enroll_id,
        'class_name' => $class_name,
        'speaking' => $g_speaking,
        'listening' => $g_listening,
        'writing' => $g_writing,
        'overall' => $g_overall
    ];
}
$stmt2->close();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Học viên khóa học <?= htmlspecialchars($course_name) ?></title>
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
            <h3 class="mb-4 text-primary">
                <i class="bi bi-people"></i> Học viên khóa học: <?= htmlspecialchars($course_name) ?>
            </h3>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="<?= BASE_URL ?>/modules/teacher_course.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Quay lại danh sách khóa học
                </a>

                <form class="d-flex gap-2" method="GET" action="">
                    <input type="hidden" name="course_id" value="<?= $course_id ?>">
                    <input name="q" class="form-control" type="search" placeholder="Tìm theo tên học viên" aria-label="Search" value="<?= htmlspecialchars($q) ?>">
                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Tìm</button>
                    <?php if ($q !== ''): ?>
                        <a href="<?= BASE_URL ?>/modules/teacher_course_students.php?course_id=<?= $course_id ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Xóa bộ lọc
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (empty($students_arr)): ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Không có học viên nào trong khóa học này.
                </div>
            <?php else: ?>
                <table class="table table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Họ tên</th>
                            <th>Lớp</th>
                            <th>Điện thoại</th>
                            <th>Email</th>
                            <th>Speaking</th>
                            <th>Listening</th>
                            <th>Writing</th>
                            <th>Overall</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($students_arr as $s): ?>
                        <?php $editing = (isset($_GET['edit']) && $_GET['edit'] == $s['enrollment_id']); ?>

                        <tr>
                            <td><?= htmlspecialchars($s['student_name']) ?></td>
                            <td><?= htmlspecialchars($s['class_name']) ?></td>
                            <td><?= htmlspecialchars($s['phone']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>

                            <?php if ($editing): ?>
                            <form method="POST" action="<?= BASE_URL ?>/handle/teacher_save_grade.php">
                                <input type="hidden" name="enrollment_id" value="<?= $s['enrollment_id'] ?>">
                                <input type="hidden" name="course_id" value="<?= $course_id ?>">

                                <td><input class="form-control" type="number" step="0.1" min="0" max="10" name="speaking" value="<?= htmlspecialchars($s['speaking'] ?? '') ?>"></td>
                                <td><input class="form-control" type="number" step="0.1" min="0" max="10" name="listening" value="<?= htmlspecialchars($s['listening'] ?? '') ?>"></td>
                                <td><input class="form-control" type="number" step="0.1" min="0" max="10" name="writing" value="<?= htmlspecialchars($s['writing'] ?? '') ?>"></td>
                                <td><input class="form-control" type="number" step="0.1" min="0" max="10" name="overall" value="<?= htmlspecialchars($s['overall'] ?? '') ?>"></td>

                                <td>
                                    <button class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Lưu</button>
                                </td>
                            </form>

                            <?php else: ?>
                                <td><?= htmlspecialchars($s['speaking'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['listening'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['writing'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['overall'] ?? '-') ?></td>

                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="?course_id=<?= $course_id ?>&edit=<?= $s['enrollment_id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                        <?= ($s['speaking'] === null ? "Nhập điểm" : "Sửa điểm") ?>
                                    </a>
                                </td>
                            <?php endif; ?>

                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
