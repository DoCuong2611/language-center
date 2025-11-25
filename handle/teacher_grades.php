session_start();
<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

// Cập nhật điểm nếu có POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollment_id = $_POST['enrollment_id'];
    $score = $_POST['score'];

    $stmt = $conn->prepare("UPDATE grades SET score = ? WHERE enrollment_id = ?");
    $stmt->bind_param("di", $score, $enrollment_id);
    $stmt->execute();
}

// Lấy danh sách học viên và điểm
$sql = "
SELECT e.enrollment_id, s.student_name, g.score
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
LEFT JOIN grades g ON e.enrollment_id = g.enrollment_id
WHERE e.class_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();
