<?php
// teacher_schedule_request_approve.php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Only admin
if (!(isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin')) {
    die("Bạn không có quyền truy cập.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = $_GET['action'] ?? null;

if (!$id || !$action) {
    die("Thiếu tham số.");
}

$conn = getDbConnection();

// Lấy đơn yêu cầu
$stmt = $conn->prepare("SELECT * FROM teacher_schedule_requests WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$request = $stmt->get_result()->fetch_assoc();

if (!$request) {
    die("Không tìm thấy yêu cầu.");
}

if ($action === 'approve') {
    // DUYỆT → cập nhật lịch dạy (schedules)
    $stmt2 = $conn->prepare("UPDATE schedules SET schedule_date = ?, start_time = ?, end_time = ?, room = ? WHERE schedule_id = ?");
    $stmt2->bind_param("ssssi", $request['new_date'], $request['new_start'], $request['new_end'], $request['new_room'], $request['schedule_id']);
    $stmt2->execute();

    // Cập nhật trạng thái yêu cầu
    $conn->query("UPDATE teacher_schedule_requests SET status = 'approved' WHERE id = $id");

} elseif ($action === 'reject') {
    // TỪ CHỐI
    $conn->query("UPDATE teacher_schedule_requests SET status = 'rejected' WHERE id = $id");
}

header("Location: ../modules/teacher_schedule_reques_list.php");
exit();
?>
