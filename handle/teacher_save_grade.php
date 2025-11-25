<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;

if (!$user || $user['role'] !== 'teacher') {
    header("Location: " . BASE_URL . "/views/home.php");
    exit;
}

$conn = getDbConnection();

// Lấy dữ liệu từ form
$enrollment_id = intval($_POST['enrollment_id'] ?? 0);
$class_id = intval($_POST['class_id'] ?? 0);
$course_id = intval($_POST['course_id'] ?? 0);
$speaking  = $_POST['speaking'] === "" ? null : floatval($_POST['speaking']);
$listening = $_POST['listening'] === "" ? null : floatval($_POST['listening']);
$writing   = $_POST['writing'] === "" ? null : floatval($_POST['writing']);
$overall   = $_POST['overall'] === "" ? null : floatval($_POST['overall']);

if ($enrollment_id <= 0) {
    $_SESSION['error'] = "Dữ liệu không hợp lệ (enrollment_id không tìm thấy).";
    if ($course_id > 0) {
        header("Location: " . BASE_URL . "/modules/teacher_course_students.php?course_id=" . $course_id);
    } else {
        header("Location: " . BASE_URL . "/modules/teacher_student.php");
    }
    exit;
}

/* Validation: kiểm tra các điểm phải nằm trong khoảng 0-10 nếu được nhập
   Ít nhất một trường phải được nhập */
$errors = [];

/* Kiểm tra ít nhất một trường được nhập */
if ($speaking === null && $listening === null && $writing === null && $overall === null) {
    $errors[] = "Vui lòng nhập ít nhất một điểm (Speaking, Listening, Writing hoặc Overall).";
}

if ($speaking !== null && ($speaking < 0 || $speaking > 10)) {
    $errors[] = "Speaking phải nằm trong khoảng 0-10.";
}
if ($listening !== null && ($listening < 0 || $listening > 10)) {
    $errors[] = "Listening phải nằm trong khoảng 0-10.";
}
if ($writing !== null && ($writing < 0 || $writing > 10)) {
    $errors[] = "Writing phải nằm trong khoảng 0-10.";
}
if ($overall !== null && ($overall < 0 || $overall > 10)) {
    $errors[] = "Overall phải nằm trong khoảng 0-10.";
}

if (!empty($errors)) {
    $_SESSION['error'] = "Lỗi nhập liệu: " . implode(" ", $errors);
    if ($course_id > 0) {
        header("Location: " . BASE_URL . "/modules/teacher_course_students.php?course_id=" . $course_id . "&edit=" . $enrollment_id);
    } else {
        header("Location: " . BASE_URL . "/modules/teacher_student.php?class_id=" . $class_id . "&edit=" . $enrollment_id);
    }
    exit;
}

/* Lấy teacher_id của tài khoản đang đăng nhập */
$sqlTeacher = "SELECT teacher_id FROM teachers WHERE user_id = ?";
$stmtTeacher = $conn->prepare($sqlTeacher);
$stmtTeacher->bind_param("i", $user['user_id']);
$stmtTeacher->execute();
$stmtTeacher->bind_result($teacher_id);
$stmtTeacher->fetch();
$stmtTeacher->close();

if (!$teacher_id) {
    die("<h3 class='text-danger text-center mt-4'>Không tìm thấy hồ sơ giáo viên.</h3>");
}

/* Kiểm tra enrollment_id có thuộc lớp của giáo viên không */
$sqlCheck = "
    SELECT c.class_id 
    FROM enrollments e
    JOIN classes c ON c.class_id = e.class_id
    WHERE e.enrollment_id = ? AND c.teacher_id = ?
";

$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("ii", $enrollment_id, $teacher_id);
$stmtCheck->execute();
$stmtCheck->bind_result($class_id);
$hasPermission = $stmtCheck->fetch();
$stmtCheck->close();

if (!$hasPermission) {
    $_SESSION['error'] = "Bạn không có quyền sửa điểm học viên này.";
    if ($course_id > 0) {
        header("Location: " . BASE_URL . "/modules/teacher_course_students.php?course_id=" . $course_id);
    } else {
        header("Location: " . BASE_URL . "/modules/teacher_student.php");
    }
    exit;
}

/* Kiểm tra xem đã có record trong bảng grades chưa */
$sqlExist = "SELECT grade_id FROM grades WHERE enrollment_id = ?";
$stmtExist = $conn->prepare($sqlExist);
$stmtExist->bind_param("i", $enrollment_id);
$stmtExist->execute();
$stmtExist->bind_result($grade_id);
$hasGrade = $stmtExist->fetch();
$stmtExist->close();

if ($hasGrade) {
    /* UPDATE */
    $sqlUpdate = "
        UPDATE grades 
        SET speaking = ?, listening = ?, writing = ?, overall = ?
        WHERE enrollment_id = ?
    ";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("dddii",
        $speaking, $listening, $writing, $overall, $enrollment_id
    );
    $stmtUpdate->execute();
    $stmtUpdate->close();
    $_SESSION['success'] = "Cập nhật điểm thành công!";
} else {
    /* INSERT */
    $sqlInsert = "
        INSERT INTO grades (enrollment_id, speaking, listening, writing, overall)
        VALUES (?, ?, ?, ?, ?)
    ";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param("idddd",
        $enrollment_id, $speaking, $listening, $writing, $overall
    );
    $stmtInsert->execute();
    $stmtInsert->close();
    $_SESSION['success'] = "Nhập điểm thành công!";
}

/* Trả về trang danh sách học viên */
if ($course_id > 0) {
    header("Location: " . BASE_URL . "/modules/teacher_course_students.php?course_id=" . $course_id);
} else {
    header("Location: " . BASE_URL . "/modules/teacher_student.php?class_id=" . $class_id);
}
exit;
