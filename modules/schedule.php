<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

// Bật hiển thị lỗi tạm thời để debug nếu trang trắng
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = getDbConnection();
checkAdminAuth();

// ========== LẤY DANH SÁCH LỊCH HỌC ==========
$sql = "SELECT s.*, c.course_name, cl.class_name,
    COALESCE(st.teacher_name, sut.fullname, ct.teacher_name, cut.fullname) AS teacher_name
    FROM schedules s
    JOIN classes cl ON s.class_id = cl.class_id
    JOIN courses c ON cl.course_id = c.course_id
    LEFT JOIN teachers st ON s.teacher_id = st.teacher_id
    LEFT JOIN users sut ON st.user_id = sut.user_id
    LEFT JOIN teachers ct ON cl.teacher_id = ct.teacher_id
    LEFT JOIN users cut ON ct.user_id = cut.user_id
    ORDER BY s.schedule_id DESC";

$result = $conn->query($sql);

// ========== LẤY DANH SÁCH YÊU CẦU ĐỔI LỊCH (from teacher_schedule_requests) ==========
$request_sql = "
    SELECT tr.*, 
           u.fullname AS teacher_name,
           cl.class_name,
           s.schedule_date AS old_date,
           s.start_time AS old_start,
           s.end_time AS old_end,
           s.room AS old_room
    FROM teacher_schedule_requests tr
    INNER JOIN schedules s ON tr.schedule_id = s.schedule_id
    INNER JOIN classes cl ON s.class_id = cl.class_id
    INNER JOIN teachers t ON tr.teacher_id = t.teacher_id
    INNER JOIN users u ON t.user_id = u.user_id
    WHERE tr.status = 'pending'
    ORDER BY tr.created_at DESC
";
$requests = $conn->query($request_sql);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý lịch học</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">

</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex">
<?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

<div class="container-fluid p-4">

<h2>Quản lý lịch học</h2>
<a class="btn btn-primary mb-3" href="schedule_form.php">+ Thêm lịch học</a>

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<!-- ========== BẢNG LỊCH HỌC ========== -->
<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Khóa học</th>
    <th>Lớp</th>
    <th>Giáo viên</th>
    <th>Ngày học</th>
    <th>Giờ bắt đầu</th>
    <th>Giờ kết thúc</th>
    <th>Phòng</th>
    <th>Thao tác</th>
</tr>
</thead>
<tbody>

<?php while($r = $result->fetch_assoc()): ?>
<?php
    $date_obj = DateTime::createFromFormat('Y-m-d', $r['schedule_date']);
    $formatted_date = $date_obj ? $date_obj->format('d/m/Y') : $r['schedule_date'];
?>
<tr>
    <td><?= $r['schedule_id'] ?></td>
    <td><?= htmlspecialchars($r['course_name']) ?></td>
    <td><?= htmlspecialchars($r['class_name']) ?></td>
    <td><?= htmlspecialchars($r['teacher_name'] ?? '') ?></td>
    <td><?= $formatted_date ?></td>
    <td><?= $r['start_time'] ?></td>
    <td><?= $r['end_time'] ?></td>
    <td><?= $r['room'] ?></td>
    <td>
        <a class="btn btn-warning btn-sm" href="schedule_form.php?id=<?= $r['schedule_id'] ?>">Sửa</a>
        <a class="btn btn-danger btn-sm"
           onclick="return confirm('Xóa lịch học?')"
           href="../handle/schedule_handle.php?action=delete&id=<?= $r['schedule_id'] ?>">
            Xóa
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<hr class="my-4">

<!-- ========== BẢNG YÊU CẦU ĐỔI LỊCH ========== -->
<h3>Yêu cầu chỉnh sửa lịch của giáo viên</h3>

<?php if ($requests->num_rows > 0): ?>

<table class="table table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Giáo viên</th>
    <th>Lớp</th>
    <th>Ngày cũ</th>
    <th>Ngày đề xuất</th>
    <th>Giờ cũ</th>
    <th>Giờ đề xuất</th>
    <th>Phòng</th>
    <th>Lý do</th>
    <th>Thao tác</th>
</tr>
</thead>
<tbody>

<?php while ($rq = $requests->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($rq['id']) ?></td>
    <td><?= htmlspecialchars($rq['teacher_name']) ?></td>
    <td><?= htmlspecialchars($rq['class_name']) ?></td>

    <td><?= htmlspecialchars($rq['old_date']) ?><br><?= htmlspecialchars($rq['old_start']) ?> → <?= htmlspecialchars($rq['old_end']) ?></td>
    <td><?= htmlspecialchars($rq['new_date']) ?><br><?= htmlspecialchars($rq['new_start']) ?> → <?= htmlspecialchars($rq['new_end']) ?></td>

    <td><?= htmlspecialchars($rq['old_start']) ?> - <?= htmlspecialchars($rq['old_end']) ?></td>
    <td><?= htmlspecialchars($rq['new_start']) ?> - <?= htmlspecialchars($rq['new_end']) ?></td>

    <td><?= htmlspecialchars($rq['new_room']) ?></td>
    <td><?= nl2br(htmlspecialchars($rq['reason'])) ?></td>

    <td>
        <a class="btn btn-success btn-sm"
           href="../handle/schedule_handle.php?action=approve_request&id=<?= $rq['id'] ?>">
           Duyệt
        </a>

        <a class="btn btn-danger btn-sm"
           href="../handle/schedule_handle.php?action=reject_request&id=<?= $rq['id'] ?>"
           onclick="return confirm('Từ chối yêu cầu này?')">
           Từ chối
        </a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>
<p class="text-muted">Không có yêu cầu đổi lịch nào đang chờ xử lý.</p>
<?php endif; ?>

</div></div>
</body>
</html>
