<?php
require_once __DIR__ . '/../core/db_connect.php';
$conn = getDbConnection();
session_start();

// Nếu chưa có student_id trong session, thử lấy từ session user
if (!isset($_SESSION['student_id'])) {
    if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'student') {
        $user_id = $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null;
        if ($user_id) {
            $lookup = $conn->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
            if ($lookup) {
                $lookup->bind_param("i", $user_id);
                $lookup->execute();
                $res = $lookup->get_result();
                $r = $res->fetch_assoc();
                if ($r && isset($r['student_id'])) {
                    $_SESSION['student_id'] = $r['student_id'];
                }
                $lookup->close();
            }
        }
    }
}

if (!isset($_SESSION['student_id'])) {
    header("Location: ../views/home.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$query = "
SELECT 
    sc.schedule_date,
    sc.start_time,
    sc.end_time,
    sc.room,
    cl.class_name,
    c.course_name
FROM enrollments e
JOIN classes cl ON e.class_id = cl.class_id
JOIN courses c ON cl.course_id = c.course_id
JOIN schedules sc ON sc.class_id = cl.class_id
WHERE e.student_id = ? AND e.status = 'approved'
ORDER BY sc.schedule_date, sc.start_time
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$schedules = [];
while ($row = $result->fetch_assoc()) {
    $schedules[] = $row;
}

$stmt->close();
$conn->close();
