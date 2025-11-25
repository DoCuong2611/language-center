<?php
// modules/student_profile.php
require_once __DIR__ . '/../core/db_connect.php';
$conn = getDbConnection();

// Kiểm tra đăng nhập
session_start();
// Nếu chưa có student_id trong session, thử lấy từ session user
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

$student_id = $_SESSION['student_id'];

// Lấy thông tin học sinh + thông tin user liên quan
$hasDob = false;
$colCheck = $conn->query("SHOW COLUMNS FROM students LIKE 'date_of_birth'");
if ($colCheck && $colCheck->num_rows > 0) {
    $hasDob = true;
}

$selectCols = 's.student_id, s.student_name, s.phone, s.address';
if ($hasDob) $selectCols .= ', s.date_of_birth';
$selectCols .= ', u.fullname, u.email';

$query = "SELECT $selectCols
          FROM students s
          LEFT JOIN users u ON s.user_id = u.user_id
          WHERE s.student_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();
$conn->close();
