<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

// Handle delete via query param (?delete=course_id)
if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $delId);
    $stmt->execute();
    header("Location: ../modules/course.php");
    exit;
}

// Handle save from POST (add/update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = intval($_POST['course_id'] ?? 0);
    $course_name = trim($_POST['course_name'] ?? '');
    $class_name = trim($_POST['class_name'] ?? '');
    $status = trim($_POST['status'] ?? 'Đang mở lớp');

    if ($id > 0) {
        $upd = $conn->prepare("UPDATE courses SET course_name=?, class_name=?, status=? WHERE course_id=?");
        $upd->bind_param('sssi', $course_name, $class_name, $status, $id);
        $upd->execute();
    } else {
        $ins = $conn->prepare("INSERT INTO courses (course_name, class_name, status) VALUES (?, ?, ?)");
        $ins->bind_param('sss', $course_name, $class_name, $status);
        $ins->execute();
    }

    header("Location: ../modules/course.php");
    exit;
}

// If neither delete nor save was triggered, redirect to course listing
header("Location: ../modules/course.php");
exit;
?>
