<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$conn = getDbConnection();
$user = $_SESSION['user'] ?? null;
if (!$user || ($user['role'] ?? '') !== 'student') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

// Lấy student_id (từ session hoặc lookup từ users)
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) {
    $user_id = $user['user_id'] ?? $user['id'] ?? null;
    if ($user_id) {
        $lk = $conn->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
        if ($lk) {
            $lk->bind_param('i', $user_id);
            $lk->execute();
            $lk->bind_result($sid);
            if ($lk->fetch()) {
                $student_id = $sid;
                $_SESSION['student_id'] = $student_id;
            }
            $lk->close();
        }
    }
}

if (!$student_id) {
    // Không có student profile -> hiển thị thông báo
    $total_pages = 0;
    $courses = [];
    ?>
    <p>Không tìm thấy hồ sơ học viên.</p>
    <?php
    return;
}

// ======== CẤU HÌNH PHÂN TRANG ==========
$limit = 5; // mỗi trang 5 khóa
$page  = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// ======== TỔNG SỐ KHÓA HỌC ==========
$countStmt = $conn->prepare(
    "SELECT COUNT(*) AS cnt
     FROM enrollments e
     INNER JOIN classes cl ON e.class_id = cl.class_id
     INNER JOIN courses co ON cl.course_id = co.course_id
     WHERE e.student_id = ?"
);
if ($countStmt) {
    $countStmt->bind_param('i', $student_id);
    $countStmt->execute();
    $countStmt->bind_result($total_records);
    $total_records = 0;
    $countStmt->fetch();
    $countStmt->close();
} else {
    $total_records = 0;
}
$total_pages = $total_records > 0 ? ceil($total_records / $limit) : 0;

// ======== LẤY DANH SÁCH KHÓA HỌC ==========
$stmt = $conn->prepare(
    "SELECT co.course_name, co.description, cl.class_name, e.status, e.enrollment_id
     FROM enrollments e
     INNER JOIN classes cl ON e.class_id = cl.class_id
     INNER JOIN courses co ON cl.course_id = co.course_id
     WHERE e.student_id = ?
     ORDER BY e.enrollment_id DESC
     LIMIT ? OFFSET ?"
);
$courses = [];
if ($stmt) {
    $stmt->bind_param('iii', $student_id, $limit, $offset);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $courses[] = $row;
        }
    }
    $stmt->close();
}

// ======== MAP MÀU ========
function status_badge($status)
{
    switch ($status) {
        case 'pending': return '<span class="status-badge pending">Chờ duyệt</span>';
        case 'approved': return '<span class="status-badge approved">Đã duyệt</span>';
        case 'rejected': return '<span class="status-badge rejected">Từ chối</span>';
        case 'cancelled': return '<span class="status-badge cancelled">Đã hủy</span>';
    }
}
?>

<!-- ======== HIỂN THỊ DANH SÁCH ======== -->
<?php if (!empty($courses)): ?>
    <?php foreach ($courses as $c): ?>
        <div class="course-card">
            <div class="d-flex justify-content-between">
                <h5><?= htmlspecialchars($c['course_name']) ?></h5>
                <?= status_badge($c['status']) ?>
            </div>

            <p><?= nl2br(htmlspecialchars($c['description'])) ?></p>

            <div><strong>Lớp:</strong> <?= htmlspecialchars($c['class_name']) ?></div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Không có khóa học nào.</p>
<?php endif; ?>


<!-- ======== PHÂN TRANG ======== -->
<?php if ($total_pages > 1): ?>
<nav>
    <ul class="pagination mt-3">

        <!-- Previous -->
        <li class="page-item <?= ($page <= 1 ? 'disabled' : '') ?>">
            <a class="page-link" href="?page=<?= $page - 1 ?>#tab5">Trước</a>
        </li>

        <!-- Number -->
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($page == $i ? 'active' : '') ?>">
                <a class="page-link" href="?page=<?= $i ?>#tab5"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <!-- Next -->
        <li class="page-item <?= ($page >= $total_pages ? 'disabled' : '') ?>">
            <a class="page-link" href="?page=<?= $page + 1 ?>#tab5">Sau</a>
        </li>

    </ul>
</nav>
<?php endif; ?>
