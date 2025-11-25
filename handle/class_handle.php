<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $conn->real_escape_string($_POST['class_name']);
            $room = $conn->real_escape_string($_POST['room']);
            $course_id = (int)$_POST['course_id'];
            $teacher_id = (int)$_POST['teacher_id'];

            $stmt = $conn->prepare("INSERT INTO classes (class_name, room, course_id, teacher_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssii", $name, $room, $course_id, $teacher_id);
            $stmt->execute();
            header("Location: ../modules/class.php?success=1");
            exit;
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = (int)$_POST['class_id'];
            $name = $conn->real_escape_string($_POST['class_name']);
            $room = $conn->real_escape_string($_POST['room']);
            $course_id = (int)$_POST['course_id'];
            $teacher_id = (int)$_POST['teacher_id'];

            $stmt = $conn->prepare("UPDATE classes SET class_name=?, room=?, course_id=?, teacher_id=? WHERE class_id=?");
            $stmt->bind_param("ssiii", $name, $room, $course_id, $teacher_id, $id);
            $stmt->execute();
            header("Location: ../modules/class.php?updated=1");
            exit;
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $conn->query("DELETE FROM classes WHERE class_id = $id");
            header("Location: ../modules/class.php?deleted=1");
            exit;
        }
        break;

    case 'remove_student':
        if (isset($_GET['class_id']) && isset($_GET['student_id'])) {
            $class_id = (int)$_GET['class_id'];
            $student_id = (int)$_GET['student_id'];
            
            try {
                $stmt = $conn->prepare("DELETE FROM enrollments WHERE class_id = ? AND student_id = ?");
                $stmt->bind_param("ii", $class_id, $student_id);
                $stmt->execute();
                $_SESSION['success'] = 'Xóa học viên khỏi lớp thành công';
            } catch (Exception $e) {
                $_SESSION['error'] = 'Lỗi khi xóa học viên: ' . $e->getMessage();
            }
            
            header("Location: ../modules/class_view.php?class_id=$class_id");
            exit;
        }
        break;

    default:
        header("Location: ../modules/class.php");
        exit;
}
?>