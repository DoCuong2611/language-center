<?php
// handle/admin_approve_enrollment.php
require_once __DIR__ . '/../core/db_connect.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    $_SESSION['error_msg'] = "Bạn không có quyền truy cập.";
    header("Location: ../views/home.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['enrollment_id'])) {
    try {
        $conn = getDbConnection();
        $enrollment_id = intval($_POST['enrollment_id']);
        $action = $_POST['action'];

        if ($action === 'approve') {
            // Cập nhật trạng thái thành 'approved'
            $update = $conn->prepare("UPDATE enrollments SET status = 'approved' WHERE enrollment_id = ?");
            if (!$update) {
                throw new Exception("Lỗi chuẩn bị truy vấn cập nhật");
            }
            $update->bind_param("i", $enrollment_id);
            if ($update->execute()) {
                $_SESSION['success_msg'] = "Đã duyệt đăng ký thành công!";
            } else {
                throw new Exception("Không thể cập nhật đăng ký");
            }
            $update->close();
        } elseif ($action === 'reject') {
            // Cập nhật trạng thái thành 'rejected' (từ chối)
            $update = $conn->prepare("UPDATE enrollments SET status = 'rejected' WHERE enrollment_id = ?");
            if (!$update) {
                throw new Exception("Lỗi chuẩn bị truy vấn cập nhật");
            }
            $update->bind_param("i", $enrollment_id);
            if ($update->execute()) {
                $_SESSION['success_msg'] = "Đã từ chối đăng ký.";
            } else {
                throw new Exception("Không thể cập nhật đăng ký");
            }
            $update->close();
        }

        $conn->close();

    } catch (Exception $e) {
        $_SESSION['error_msg'] = "Lỗi: " . $e->getMessage();
        error_log("Error in admin_approve_enrollment.php: " . $e->getMessage());
    }

    header("Location: ../views/admin_approve_enrollments.php");
    exit;
}

$_SESSION['error_msg'] = "Yêu cầu không hợp lệ.";
header("Location: ../views/admin_approve_enrollments.php");
exit;
?>
