<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();

// Lấy teacher_id thật từ bảng teachers
$sqlTeacher = "SELECT teacher_id FROM teachers WHERE user_id = ?";
$stmtT = $conn->prepare($sqlTeacher);
$stmtT->bind_param("i", $_SESSION['user']['id']);
$stmtT->execute();
$resT = $stmtT->get_result();
$rowT = $resT->fetch_assoc();

if (!$rowT) {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$teacher_id = $rowT['teacher_id'];

// Lấy các khóa mà giáo viên đang dạy + tổng số lớp
$sql = "
    SELECT 
        cs.course_id,
        cs.course_name,
        cs.description,
        COUNT(c.class_id) AS total_classes
    FROM courses cs
    JOIN classes c ON cs.course_id = c.course_id
    WHERE c.teacher_id = ?
    GROUP BY cs.course_id
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$courses = $result->fetch_all(MYSQLI_ASSOC);

// Lấy số học viên / mỗi lớp
$class_student = [];

$sql2 = "
    SELECT 
        c.course_id,
        c.class_id,
        COUNT(sc.student_id) AS total_students
    FROM classes c
    LEFT JOIN student_classes sc ON sc.class_id = c.class_id
    WHERE c.teacher_id = ?
    GROUP BY c.class_id
";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $teacher_id);
$stmt2->execute();
$res2 = $stmt2->get_result();

while ($r = $res2->fetch_assoc()) {
    $class_student[$r['course_id']][] = $r['total_students'];
}

?>
