<?php
require_once '../core/check_admin.php';
require_once '../core/db_connect.php';
session_start();
$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);
    $certificate_code = trim($_POST['certificate_code']);
    $issue_date = $_POST['issue_date'];

    if (!$student_id || !$course_id || !$certificate_code || !$issue_date) {
        $_SESSION['error'] = "⚠️ Thiếu thông tin. Vui lòng nhập đầy đủ!";
        header('Location: ../views/admin_certificate.php');
        exit;
    }

    // Kiểm tra học viên được duyệt khóa học chưa
    $check = $conn->prepare("
        SELECT 1 FROM enrollments e
        JOIN classes cl ON e.class_id = cl.class_id
        WHERE e.student_id=? AND cl.course_id=? AND e.status='approved' LIMIT 1
    ");
    $check->bind_param('ii', $student_id, $course_id);
    $check->execute();
    if ($check->get_result()->num_rows == 0) {
        $_SESSION['error'] = "❌ Học viên chưa được duyệt khóa học này!";
        header('Location: ../views/admin_certificate.php');
        exit;
    }

    // Kiểm tra chứng chỉ trùng học viên + khóa học
    $dup = $conn->prepare("SELECT 1 FROM certificates WHERE student_id=? AND course_id=?");
    $dup->bind_param('ii', $student_id, $course_id);
    $dup->execute();
    if ($dup->get_result()->num_rows > 0) {
        $_SESSION['error'] = "⚠️ Học viên này đã có chứng chỉ cho khóa học này!";
        header('Location: ../views/admin_certificate.php');
        exit;
    }

    // Kiểm tra trùng mã chứng chỉ
    $dup_code = $conn->prepare("SELECT 1 FROM certificates WHERE certificate_code=?");
    $dup_code->bind_param('s', $certificate_code);
    $dup_code->execute();
    if ($dup_code->get_result()->num_rows > 0) {
        $_SESSION['error'] = "⚠️ Mã chứng chỉ '$certificate_code' đã tồn tại!";
        header('Location: ../views/admin_certificate.php');
        exit;
    }

    // Thêm chứng chỉ
    $stmt = $conn->prepare("
        INSERT INTO certificates (student_id, course_id, certificate_code, issue_date, status)
        VALUES (?, ?, ?, ?, 'issued')
    ");
    $stmt->bind_param('iiss', $student_id, $course_id, $certificate_code, $issue_date);

    if ($stmt->execute()) {
        $_SESSION['success'] = "✅ Cấp chứng chỉ thành công!";
    } else {
        $_SESSION['error'] = "❌ Lỗi khi lưu dữ liệu vào hệ thống.";
    }

    header('Location: ../views/admin_certificate.php');
    exit;
}
