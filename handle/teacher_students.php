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

$sql = "
SELECT s.student_id, s.student_name, s.phone, s.address
FROM students s
JOIN enrollments e ON s.student_id = e.student_id
WHERE e.class_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();
