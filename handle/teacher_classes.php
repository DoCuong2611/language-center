session_start();
<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra phân quyền theo cấu trúc session mới
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$teacher_id = $_SESSION['user']['id'] ?? $_SESSION['teacher_id'] ?? null;
if (!$teacher_id) {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$query = "
SELECT c.class_id, c.class_name, cs.course_name, cs.start_date, cs.end_date
FROM classes c
JOIN courses cs ON c.course_id = cs.course_id
WHERE c.teacher_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
