<?php
// handle/teacher_schedule_handle.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../core/db_connect.php';

$conn = getDbConnection();

// Kiểm tra user
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    die("Không có quyền truy cập");
}

$teacher_username = $_SESSION['user']['username'];

// Lấy teacher_id từ username
$sql = "
    SELECT t.teacher_id
    FROM teachers t
    JOIN users u ON u.user_id = t.user_id
    WHERE u.username = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $teacher_username);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();

if (!$teacher) {
    die("Không tìm thấy giáo viên");
}

$teacher_id = $teacher['teacher_id'];


// ----------------------------------------------
// LẤY FILTER NGƯỜI DÙNG CHỌN
// ----------------------------------------------
$filter_status = $_GET['status'] ?? '';
$filter_date   = $_GET['date'] ?? '';
$filter_class  = $_GET['class'] ?? '';
$filter_course = $_GET['course'] ?? '';


// ----------------------------------------------
// QUERY LẤY LỊCH GIẢNG
// ----------------------------------------------
$sql = "
    SELECT s.schedule_id, s.schedule_date, s.start_time, s.end_time, s.room,
           c.class_name, c.class_id,
           co.course_id, co.course_name
    FROM schedules s
    JOIN classes c ON s.class_id = c.class_id
    JOIN courses co ON c.course_id = co.course_id
    WHERE c.teacher_id = ?
";

// APPLY FILTER
$types = "i";
$params = [$teacher_id];

if ($filter_date !== "") {
    $sql .= " AND s.schedule_date = ? ";
    $types .= "s";
    $params[] = $filter_date;
}

if ($filter_class !== "") {
    $sql .= " AND c.class_id = ? ";
    $types .= "i";
    $params[] = $filter_class;
}

if ($filter_course !== "") {
    $sql .= " AND co.course_id = ? ";
    $types .= "i";
    $params[] = $filter_course;
}

$sql .= " ORDER BY s.schedule_date ASC, s.start_time ASC ";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$rs = $stmt->get_result();

$schedules = [];
$now = strtotime(date("Y-m-d H:i:s"));

while ($row = $rs->fetch_assoc()) {

    // --------------------------
    // TÍNH TRẠNG THÁI BUỔI HỌC
    // --------------------------
    $start_ts = strtotime($row['schedule_date'] . ' ' . $row['start_time']);
    $end_ts   = strtotime($row['schedule_date'] . ' ' . $row['end_time']);

    if ($now < $start_ts) {
        $row['status'] = "Sắp diễn ra";
    } elseif ($now >= $start_ts && $now <= $end_ts) {
        $row['status'] = "Đang diễn ra";
    } else {
        $row['status'] = "Đã kết thúc";
    }

    // --------------------------
    // CHECK TRÙNG GIỜ cơ bản
    // --------------------------
    $check_sql = "
        SELECT schedule_id 
        FROM schedules
        WHERE class_id = ?
          AND schedule_date = ?
          AND (
               (? BETWEEN start_time AND end_time)
               OR
               (? BETWEEN start_time AND end_time)
               OR
               (start_time BETWEEN ? AND ?)
              )
          AND schedule_id != ?
    ";
    $chk = $conn->prepare($check_sql);
    $chk->bind_param(
        "isssssi",
        $row['class_id'],
        $row['schedule_date'],
        $row['start_time'],
        $row['end_time'],
        $row['start_time'],
        $row['end_time'],
        $row['schedule_id']
    );
    $chk->execute();
    $conflict = $chk->get_result()->num_rows > 0;

    $row['conflict'] = $conflict;

    $schedules[] = $row;
}


// LỌC THEO TRẠNG THÁI (sau khi tính)
if ($filter_status !== "") {
    $schedules = array_filter($schedules, function($item) use ($filter_status) {
        return $item['status'] === $filter_status;
    });
}

