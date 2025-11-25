<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // 🟢 Cập nhật học viên
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['student_id'] ?? 0);
            $student_name = trim($_POST['student_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');

            if ($id <= 0 || $student_name === '') {
                header("Location: ../modules/student.php?error=" . urlencode("Thiếu thông tin học viên."));
                exit;
            }

            $stmt = $conn->prepare("UPDATE students SET student_name=?, phone=? WHERE student_id=?");
            $stmt->bind_param("ssi", $student_name, $phone, $id);
            $stmt->execute();
            $stmt->close();

            header("Location: ../modules/student.php?updated=1");
            exit;
        }
        break;

    // 🔴 Xóa học viên
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['student_id'] ?? 0);
            if ($id > 0) {
                // Gỡ liên kết trong enrollments (nếu có)
                $conn->query("UPDATE enrollments SET student_id = NULL WHERE student_id = $id");
                $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->close();
                header("Location: ../modules/student.php?deleted=1");
            } else {
                header("Location: ../modules/student.php?error=" . urlencode("Không xác định học viên."));
            }
            exit;
        }
        break;

    default:
        header("Location: ../modules/student.php");
        exit;
}
?>
