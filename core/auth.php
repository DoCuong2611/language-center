<?php
// Bảo đảm cookie session hoạt động toàn site
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/');
    session_start();
}

// Nếu chưa đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: ../views/home.php?error=Vui lòng đăng nhập trước!");
    exit();
}

// Lấy thông tin user
$user = $_SESSION['user'];
$role = $user['role'];

// ✅ Kiểm tra quyền theo role
function checkAdminAuth() {
    global $role;
    if ($role !== 'admin') {
        header("Location: ../views/home.php");
        exit();
    }
}

function checkTeacherAuth() {
    global $role;
    if ($role !== 'teacher') {
        header("Location: ../views/home.php");
        exit();
    }
}

function checkStudentAuth() {
    global $role;
    if ($role !== 'student') {
        header("Location: ../views/home.php");
        exit();
    }
}

// ✅ KHÔNG redirect tự động sang dashboard.php
?>
