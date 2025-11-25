<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
checkStudentAuth();

$conn = getDbConnection();
$user_id = $_SESSION['user']['id'];

// Tìm student_id từ user_id
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) {
    $lookup = $conn->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
    $lookup->bind_param("i", $user_id);
    $lookup->execute();
    $res = $lookup->get_result();
    $row = $res->fetch_assoc();
    $lookup->close();
    $student_id = $row['student_id'] ?? null;
}

if (!$student_id) {
    $student_scores = [];
    return;
}

// Lấy điểm chi tiết theo lớp
$stmt = $conn->prepare("
    SELECT 
        st.student_name AS student_name,
        cl.class_name,
        co.course_name,
        t.teacher_name AS teacher_name,
        g.speaking,
        g.listening,
        g.writing,
        g.overall,
        e.status
    FROM enrollments e
    JOIN students st ON e.student_id = st.student_id
    JOIN classes cl ON e.class_id = cl.class_id
    JOIN courses co ON cl.course_id = co.course_id
    LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id
    LEFT JOIN grades g ON g.enrollment_id = e.enrollment_id
    WHERE e.student_id = ?
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
// Ensure returned rows always include a 'reading' key for compatibility with views
$student_scores = $result->fetch_all(MYSQLI_ASSOC);
foreach ($student_scores as &$row) {
    if (!array_key_exists('reading', $row)) {
        $row['reading'] = null;
    }
}
unset($row);