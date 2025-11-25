<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;

if (!$user || $user['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();

/* Lấy student_id từ user_id */
$sqlStudent = "SELECT student_id FROM students WHERE user_id = ?";
$stmtStudent = $conn->prepare($sqlStudent);
$stmtStudent->bind_param("i", $user['user_id']);
$stmtStudent->execute();
$stmtStudent->bind_result($student_id);
$stmtStudent->fetch();
$stmtStudent->close();

if (!$student_id) {
    error_log("[student_courses.php] Không tìm thấy student_id cho user_id=" . ($user['user_id'] ?? 'null'));
    die("Lỗi: Hồ sơ học viên chưa được thiết lập.");
}

/* Lấy danh sách khóa học mà học viên đã đăng ký */
    $sqlRegistered = "
    SELECT DISTINCT c.course_id, c.course_name, c.description, cl.class_name, t.teacher_name, e.status AS enrollment_status, cl.class_id, c.start_date, c.end_date
    FROM courses c
    JOIN classes cl ON c.course_id = cl.course_id
    JOIN enrollments e ON cl.class_id = e.class_id
    LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE e.student_id = ?
    ORDER BY c.course_name ASC
";


    $stmtRegistered = $conn->prepare($sqlRegistered);
    $stmtRegistered->bind_param("i", $student_id);
    $stmtRegistered->execute();
    $stmtRegistered->bind_result($course_id, $course_name, $description, $class_name, $teacher_name, $enrollment_status, $class_id, $start_date, $end_date);

    $registered_courses = [];
    $row_count = 0;
    while ($stmtRegistered->fetch()) {
        $row_count++;
        // Tính trạng thái hiển thị dựa trên status và ngày lớp
        $display_status = '';
        $status = $enrollment_status;

        if ($status === null || $status === 'pending') {
            $display_status = 'Chờ duyệt';
        } elseif ($status === 'rejected') {
            $display_status = 'Bị từ chối';
        } elseif ($status === 'cancelled') {
            $display_status = 'Đã hủy';
        } elseif ($status === 'approved') {
            // Nếu có ngày bắt đầu/kết thúc, so sánh với ngày hôm nay
            try {
                $today = new DateTime('today');
                $sd = $start_date ? new DateTime($start_date) : null;
                $ed = $end_date ? new DateTime($end_date) : null;

                if ($sd && $today < $sd) {
                    $display_status = 'Đang mở lớp';
                } elseif ($sd && $ed && $today >= $sd && $today <= $ed) {
                    $display_status = 'Đã bắt đầu';
                } elseif ($ed && $today > $ed) {
                    $display_status = 'Đã kết thúc';
                } else {
                    // Nếu không có đủ thông tin ngày, giữ nhãn chung
                    $display_status = 'Đã duyệt';
                }
            } catch (Exception $ex) {
                $display_status = 'Đã duyệt';
            }
        } else {
            $display_status = $status;
        }

        $registered_courses[] = [
            'course_id' => $course_id,
            'course_name' => $course_name,
            'description' => $description,
            'class_name' => $class_name,
            'teacher_name' => $teacher_name,
            'enrollment_status' => $enrollment_status,
            'display_status' => $display_status,
            'class_id' => $class_id,
            'start_date' => $start_date,
            'end_date' => $end_date
        ];
    }
    $stmtRegistered->close();

    // Phân loại thành các danh sách riêng để view dễ hiển thị
    $approved_courses = [];
    $rejected_courses = [];
    $cancelled_courses = [];
    $pending_courses = [];

    foreach ($registered_courses as $rc) {
        $st = $rc['enrollment_status'];
        if ($st === null || $st === 'pending') {
            $pending_courses[] = $rc;
        } elseif ($st === 'approved') {
            $approved_courses[] = $rc;
        } elseif ($st === 'rejected') {
            $rejected_courses[] = $rc;
        } elseif ($st === 'cancelled') {
            $cancelled_courses[] = $rc;
        } else {
            // rơi vào nhóm pending theo mặc định
            $pending_courses[] = $rc;
        }
    }

    // Đếm enrollments theo status
    $sqlCount = "SELECT status, COUNT(*) as cnt FROM enrollments WHERE student_id = ? GROUP BY status";
    $stmtCount = $conn->prepare($sqlCount);
    $stmtCount->bind_param("i", $student_id);
    $stmtCount->execute();
    $stmtCount->bind_result($status, $cnt);
    while ($stmtCount->fetch()) {
        error_log("[student_courses.php] student_id=$student_id, status=$status, count=$cnt");
    }
    $stmtCount->close();

/* Lấy danh sách khóa học mà học viên có thể đăng ký */
$sqlAvailable = "
    SELECT DISTINCT c.course_id, c.course_name, c.description, cl.class_name, t.teacher_name, cl.class_id
    FROM courses c
    JOIN classes cl ON c.course_id = cl.course_id
    LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id
    WHERE cl.class_id NOT IN (
        SELECT class_id FROM enrollments WHERE student_id = ? AND status IN ('approved', 'pending')
    )
    ORDER BY c.course_name ASC
";

$stmtAvailable = $conn->prepare($sqlAvailable);
$stmtAvailable->bind_param("i", $student_id);
$stmtAvailable->execute();
$stmtAvailable->bind_result($course_id, $course_name, $description, $class_name, $teacher_name, $class_id);

$available_courses = [];
while ($stmtAvailable->fetch()) {
    $available_courses[] = [
        'course_id' => $course_id,
        'course_name' => $course_name,
        'description' => $description,
        'class_name' => $class_name,
        'teacher_name' => $teacher_name,
        'class_id' => $class_id
    ];
}
$stmtAvailable->close();
$conn->close();
// Không return, chỉ gán biến để view sử dụng
