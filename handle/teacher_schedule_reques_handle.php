<?php
// handle/teacher_schedule_request_handle.php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_POST['submit_request'])) {
    die("Không có dữ liệu gửi lên");
}

$conn = getDbConnection();

// Ensure teacher user
$user = $_SESSION['user'] ?? null;
if (!$user || ($user['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

// Find teacher_id from logged-in user
$user_id = (int)($user['user_id'] ?? 0);
$teacherRow = $conn->query("SELECT teacher_id FROM teachers WHERE user_id = {$user_id}")->fetch_assoc();
if (!$teacherRow) {
    die('Không tìm thấy hồ sơ giáo viên.');
}
$teacher_id = (int)$teacherRow['teacher_id'];

// Collect and validate POST fields
$schedule_id = isset($_POST['schedule_id']) ? (int)$_POST['schedule_id'] : 0;
$new_date    = trim($_POST['new_date'] ?? '');
$new_start   = trim($_POST['new_start'] ?? '');
$new_end     = trim($_POST['new_end'] ?? '');
$new_room    = trim($_POST['new_room'] ?? '');
$reason      = trim($_POST['reason'] ?? '');
$status      = 'pending'; // chờ admin duyệt

if ($schedule_id <= 0 || $reason === '') {
    header('Location: ../modules/teacher_schedule.php?request=error&msg=' . urlencode('Thiếu thông tin bắt buộc'));
    exit;
}

// Create table if not exists (safe to run)
$conn->query("CREATE TABLE IF NOT EXISTS teacher_schedule_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT NOT NULL,
    teacher_id INT NOT NULL,
    new_date DATE DEFAULT NULL,
    new_start TIME DEFAULT NULL,
    new_end TIME DEFAULT NULL,
    new_room VARCHAR(100) DEFAULT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Insert request
$stmt = $conn->prepare("INSERT INTO teacher_schedule_requests 
(schedule_id, teacher_id, new_date, new_start, new_end, new_room, reason, status) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("iissssss", $schedule_id, $teacher_id, $new_date, $new_start, $new_end, $new_room, $reason, $status);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to teacher schedule with success
header("Location: ../modules/teacher_schedule.php?request=success");
exit();
?>
