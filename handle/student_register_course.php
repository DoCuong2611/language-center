<?php
require_once __DIR__ . '/../core/db_connect.php';
session_start();

// Nếu session student_id chưa được thiết lập, cố gắng lấy từ session user (user_id -> students.student_id)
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
                    $row = $res->fetch_assoc();
                    if (!empty($row['student_id'])) {
                        $_SESSION['student_id'] = $row['student_id'];
                    }
                }
                $lookup->close();
            }
            $conn_lookup->close();
        }
    }

    if (!isset($_SESSION['student_id'])) {
        header("Location: ../views/home.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['class_id'])) {
    $conn = getDbConnection();
    $student_id = $_SESSION['student_id'];
    $class_id = intval($_POST['class_id']);

    // KIỂM TRA ĐÃ ĐĂNG KÝ TRƯỚC CHƯA
    $check = $conn->prepare("SELECT enrollment_id, status FROM enrollments WHERE student_id = ? AND class_id = ? LIMIT 1");
    $check->bind_param("ii", $student_id, $class_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['status'] === 'cancelled') {
            $update = $conn->prepare("UPDATE enrollments SET status = 'pending' WHERE enrollment_id = ?");
            $update->bind_param("i", $row['enrollment_id']);
            $update->execute();
            $_SESSION['success_msg'] = "Đã đăng ký lại, chờ duyệt!";
        }
        elseif ($row['status'] === 'approved') $_SESSION['error_msg'] = "Bạn đã được duyệt khóa học này!";
        else $_SESSION['error_msg'] = "Bạn đã đăng ký lớp này!";
    } else {
        // THÊM MỚI
        $insert = $conn->prepare("INSERT INTO enrollments (student_id, class_id, status) VALUES (?, ?, 'pending')");
        $insert->bind_param("ii", $student_id, $class_id);
        $insert->execute();
        $_SESSION['success_msg'] = "Đăng ký thành công! Đang chờ admin duyệt.";
    }

    $conn->close();
    header("Location: ../views/student_register_course.php");
    exit;
}
