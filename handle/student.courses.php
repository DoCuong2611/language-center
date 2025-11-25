<?php
require_once __DIR__ . '/../core/db_connect.php';
session_start();

// Kết nối DB
$conn = getDbConnection();
// Nếu thiếu student_id thì thử lấy từ session user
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

if (isset($_POST['cancel_course'])) {
    $student_id = $_SESSION['student_id'];
    $class_id = intval($_POST['class_id']);

    // Kiểm tra trạng thái hiện tại
    $sel = $conn->prepare("SELECT enrollment_id, status FROM enrollments WHERE student_id = ? AND class_id = ? LIMIT 1");
    $sel->bind_param("ii", $student_id, $class_id);
    $sel->execute();
    $res = $sel->get_result();

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $status = $row['status'] ?? null;

        if ($status === 'approved') {
            $_SESSION['error_msg'] = "Không thể hủy, đã được duyệt bởi admin.";
        } else {
            $update = $conn->prepare("UPDATE enrollments SET status = 'cancelled' WHERE enrollment_id = ?");
            $update->bind_param("i", $row['enrollment_id']);
            $update->execute();
            if ($update->affected_rows > 0) {
                $_SESSION['success_msg'] = "Đã hủy đăng ký khóa học thành công!";
            } else {
                $_SESSION['error_msg'] = "Không thể hủy khóa học này.";
            }
            $update->close();
        }
    } else {
        $_SESSION['error_msg'] = "Không tìm thấy đăng ký để hủy.";
    }

    $sel->close();
    $conn->close();

    header("Location: ../views/student_courses.php");
    exit;
}
