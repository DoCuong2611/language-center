<?php
// modules/teacher_schedule_request_list.php (Admin - xem đơn yêu cầu chỉnh sửa)
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();
// Chỉ admin mới được xem danh sách
if (!(isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin')) {
    die("Bạn không có quyền truy cập.");
}

$sql = "SELECT r.*, s.schedule_date, s.start_time, s.end_time, co.course_name, c.class_name, u.fullname AS teacher_name
        FROM teacher_schedule_requests r
        JOIN schedules s ON r.schedule_id = s.schedule_id
        JOIN classes c ON s.class_id = c.class_id
        JOIN courses co ON c.course_id = co.course_id
        JOIN teachers t ON r.teacher_id = t.teacher_id
        JOIN users u ON t.user_id = u.user_id
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>

<h2>Danh sách yêu cầu chỉnh sửa lịch dạy</h2>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>Giáo viên</th>
    <th>Khóa học</th>
    <th>Lớp</th>
    <th>Lịch cũ</th>
    <th>Lịch đề xuất</th>
    <th>Lý do</th>
    <th>Trạng thái</th>
    <th>Thao tác</th>
</tr>
</thead>
<tbody>
<?php while ($r = $result->fetch_assoc()): ?>
<tr>
    <td><?= $r['teacher_name'] ?></td>
    <td><?= $r['course_name'] ?></td>
    <td><?= $r['class_name'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</tbody>
</table>
