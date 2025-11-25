<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

// Allow save via POST (form uses button name="save")
if (!$action && isset($_POST['save'])) {
    $action = 'save';
}

/* ==========================
   XÓA LỊCH HỌC
=========================== */
if ($action === "delete" && $id) {

    $stmt = $conn->prepare("DELETE FROM schedules WHERE schedule_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['success'] = "Xóa lịch học thành công!";
    header("Location: ../modules/schedule.php");
    exit();
}


/* ==========================
   DUYỆT YÊU CẦU ĐỔI LỊCH
=========================== */
if ($action === "approve_request" && $id) {

    $rq = $conn->query("SELECT * FROM teacher_schedule_requests WHERE id = $id")->fetch_assoc();

    if (!$rq) {
        $_SESSION['error'] = "Không tìm thấy yêu cầu!";
        header("Location: ../modules/schedule.php");
        exit();
    }

    $update = $conn->prepare("UPDATE schedules SET schedule_date = ?, start_time = ?, end_time = ?, room = ? WHERE schedule_id = ?");

    $update->bind_param(
        "ssssi",
        $rq['new_date'],
        $rq['new_start'],
        $rq['new_end'],
        $rq['new_room'],
        $rq['schedule_id']
    );

    $update->execute();

    $conn->query("UPDATE teacher_schedule_requests SET status='approved' WHERE id=$id");

    $_SESSION['success'] = "Duyệt yêu cầu chỉnh sửa lịch thành công!";
    header("Location: ../modules/schedule.php");
    exit();
}


/* ==========================
   TỪ CHỐI YÊU CẦU
=========================== */
if ($action === "reject_request" && $id) {

    $conn->query("UPDATE teacher_schedule_requests SET status='rejected' WHERE id=$id");

    $_SESSION['success'] = "Đã từ chối yêu cầu!";
    header("Location: ../modules/schedule.php");
    exit();
}


/* ==========================
   THÊM / SỬA LỊCH HỌC
=========================== */
if ($action === "save") {

    $schedule_id   = $_POST['id'] ?? null;
    $class_id      = $_POST['class_id'];
    $schedule_date = $_POST['schedule_date'];
    $start_time    = $_POST['start_time'];
    $end_time      = $_POST['end_time'];
    $room          = $_POST['room'];
    // teacher_id may be empty string when not selected
    $teacher_id_raw = $_POST['teacher_id'] ?? null;
    $teacher_id = ($teacher_id_raw !== null && $teacher_id_raw !== '') ? (int)$teacher_id_raw : null;

    if (!$schedule_id) {
        // INSERT (include teacher_id if provided)
        if ($teacher_id !== null) {
            $stmt = $conn->prepare(
                "INSERT INTO schedules (class_id, schedule_date, start_time, end_time, room, teacher_id) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("issssi", $class_id, $schedule_date, $start_time, $end_time, $room, $teacher_id);
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO schedules (class_id, schedule_date, start_time, end_time, room) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("issss", $class_id, $schedule_date, $start_time, $end_time, $room);
        }
        $stmt->execute();
        $_SESSION['success'] = "Thêm lịch học thành công!";
    } else {
        // UPDATE (include teacher_id if provided)
        if ($teacher_id !== null) {
            $stmt = $conn->prepare(
                "UPDATE schedules SET class_id=?, schedule_date=?, start_time=?, end_time=?, room=?, teacher_id=? WHERE schedule_id=?"
            );
            $stmt->bind_param("issssii", $class_id, $schedule_date, $start_time, $end_time, $room, $teacher_id, $schedule_id);
        } else {
            $stmt = $conn->prepare(
                "UPDATE schedules SET class_id=?, schedule_date=?, start_time=?, end_time=?, room=? WHERE schedule_id=?"
            );
            $stmt->bind_param("issssi", $class_id, $schedule_date, $start_time, $end_time, $room, $schedule_id);
        }
        $stmt->execute();
        $_SESSION['success'] = "Cập nhật lịch học thành công!";
    }

    header("Location: ../modules/schedule.php");
    exit();
}

?>
