<?php
// LẤY DANH SÁCH CÁC KHÓA HỌ‌C - CHỈ LẤY KHI CHƯA ĐĂNG KÝ
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$sessionStarted = false;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    $sessionStarted = true;
}

// Nếu chưa có student_id trong session, thử lookup từ session user (user_id)
if (!isset($_SESSION['student_id'])) {
    if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'student') {
        $user_id = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? null;
        if ($user_id) {
            $conn_lookup = getDbConnection();
            $lookup = $conn_lookup->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
            if ($lookup) {
                $lookup->bind_param("i", $user_id);
                $lookup->execute();
                $res = $lookup->get_result();
                if ($res && $res->num_rows > 0) {
                    $r = $res->fetch_assoc();
                    if (!empty($r['student_id'])) {
                        $_SESSION['student_id'] = $r['student_id'];
                        // Clear any leftover login-related error messages now that we resolved student_id
                        if (isset($_SESSION['error_msg'])) unset($_SESSION['error_msg']);
                    }
                }
                $lookup->close();
            }
            $conn_lookup->close();
        }
    }

    if (!isset($_SESSION['student_id'])) {
        $_SESSION['error_msg'] = "Vui lòng đăng nhập!";
        header("Location: ../views/home.php");
        exit;
    }
}

$student_id = $_SESSION['student_id'];
$conn = getDbConnection();

// 1. KHÓA HỌC CÓ THỂ ĐĂNG KÝ
$query = "
            SELECT cl.class_id, cl.class_name, cl.room,
                c.course_name, t.teacher_name, c.duration, c.description, c.status as course_status
    FROM classes cl
    JOIN courses c ON cl.course_id = c.course_id
    JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE cl.class_id NOT IN (
        SELECT class_id FROM enrollments WHERE student_id = ? AND status IN ('approved', 'pending')
    ) AND (c.status IS NULL OR c.status <> 'Đã kết thúc')
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$available_classes = $result->fetch_all(MYSQLI_ASSOC);

// 2. ĐANG CHỜ DUYỆT
$queryPending = "
    SELECT e.enrollment_id, cl.class_id, cl.class_name, c.course_name, t.teacher_name, c.duration, c.description
    FROM enrollments e
    JOIN classes cl ON e.class_id = cl.class_id
    JOIN courses c ON cl.course_id = c.course_id
    JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE e.student_id = ? AND e.status = 'pending'
";
$stmt2 = $conn->prepare($queryPending);
$stmt2->bind_param("i", $student_id);
$stmt2->execute();
$pending_classes = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

// 3. ĐÃ ĐƯỢC DUYỆT (ĐANG HỌC)
$queryApproved = "
    SELECT cl.class_name, c.course_name, t.teacher_name, c.duration, c.description, c.status as course_status
    FROM enrollments e
    JOIN classes cl ON e.class_id = cl.class_id
    JOIN courses c ON cl.course_id = c.course_id
    JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE e.student_id = ? AND e.status = 'approved'
";
$stmt3 = $conn->prepare($queryApproved);
$stmt3->bind_param("i", $student_id);
$stmt3->execute();
$approved_classes = $stmt3->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();
