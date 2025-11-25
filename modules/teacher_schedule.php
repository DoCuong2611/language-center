<?php
// modules/teacher_schedule.php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    header("Location: " . BASE_URL . "/views/home.php");
    exit;
}

$conn = getDbConnection();

// Lấy thông tin giáo viên từ session
$user = $_SESSION['user'];
$user_id = $user['user_id'] ?? $user['id'] ?? null;

if (!$user_id) {
    die("Không thể xác định giáo viên từ session.");
}

// Lấy teacher_id từ user_id
$teacher_stmt = $conn->prepare("SELECT teacher_id FROM teachers WHERE user_id = ? LIMIT 1");
$teacher_stmt->bind_param("i", $user_id);
$teacher_stmt->execute();
$teacher_res = $teacher_stmt->get_result();
$teacher_row = $teacher_res->fetch_assoc();
$teacher_id = $teacher_row['teacher_id'] ?? null;

if (!$teacher_id) {
    die("Giáo viên chưa được thiết lập trong hệ thống.");
}

// Lấy danh sách lịch giảng dạy của giáo viên
$schedules = [];

/* Nếu có class_id truyền vào (từ trang danh sách lớp), chỉ lấy lịch của lớp đó */
$filter_class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;

$sql = "SELECT s.schedule_id, s.schedule_date, s.start_time, s.end_time, s.room,
               c.class_name, co.course_name, s.class_id
        FROM schedules s
        JOIN classes c ON s.class_id = c.class_id
        JOIN courses co ON c.course_id = co.course_id
        WHERE c.teacher_id = ?";

if ($filter_class_id > 0) {
    $sql .= " AND s.class_id = ?";
}

$sql .= " ORDER BY s.schedule_date DESC, s.start_time DESC";

$stmt = $conn->prepare($sql);
if ($filter_class_id > 0) {
    $stmt->bind_param("ii", $teacher_id, $filter_class_id);
} else {
    $stmt->bind_param("i", $teacher_id);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $row['conflict'] = false; // Placeholder for conflict check
    $row['status'] = 'Sắp diễn ra'; // Default status
    $schedules[] = $row;
}

$stmt->close();

// Xử lý bộ lọc
$filter_status = $_GET['status'] ?? '';
$filter_date = $_GET['date'] ?? '';
$filter_class = $_GET['class'] ?? '';
$filter_course = $_GET['course'] ?? '';

// Lọc danh sách lịch (client-side filtering)
$filtered_schedules = $schedules;
if ($filter_status) {
    $filtered_schedules = array_filter($filtered_schedules, fn($s) => $s['status'] === $filter_status);
}
if ($filter_date) {
    $filtered_schedules = array_filter($filtered_schedules, fn($s) => $s['schedule_date'] === $filter_date);
}
if ($filter_class) {
    $filtered_schedules = array_filter($filtered_schedules, fn($s) => stripos($s['class_name'], $filter_class) !== false);
}
if ($filter_course) {
    $filtered_schedules = array_filter($filtered_schedules, fn($s) => stripos($s['course_name'], $filter_course) !== false);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch giảng dạy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
<?php include ROOT_PATH . '/includes/header.php'; ?>
<div class="d-flex">
<?php include ROOT_PATH . '/includes/sidebar_teacher.php'; ?>

<main class="flex-fill p-4 bg-light">
    <h3 class="mb-4 text-primary"><i class="bi bi-calendar-week"></i> Lịch giảng dạy</h3>

    <?php if (isset($_GET['request']) && $_GET['request'] === 'success'): ?>
        <div class="alert alert-success">Yêu cầu chỉnh sửa lịch đã được gửi. Quản trị viên sẽ xem xét.</div>
    <?php elseif (isset($_GET['request']) && $_GET['request'] === 'error'): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['msg'] ?? 'Gửi yêu cầu thất bại.') ?></div>
    <?php endif; ?>

    <!-- Request Edit Form -->
    <div class="mb-4">
        <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#requestForm">
            <i class="bi bi-pencil-square"></i> Gửi yêu cầu chỉnh sửa lịch
        </button>
        <div class="collapse" id="requestForm">
            <div class="card card-body mb-4">
                <h5>Gửi yêu cầu chỉnh sửa lịch dạy</h5>
                <form action="<?= BASE_URL ?>/handle/teacher_schedule_reques_handle.php" method="post">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Chọn buổi</label>
                            <select name="schedule_id" class="form-select" required>
                                <option value="">-- Chọn buổi --</option>
                                <?php foreach ($schedules as $opt): ?>
                                    <option value="<?= $opt['schedule_id'] ?>"><?= date('d/m/Y', strtotime($opt['schedule_date'])) ?> - <?= htmlspecialchars($opt['class_name']) ?> (<?= $opt['start_time'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Ngày mới</label>
                            <input type="date" name="new_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Giờ bắt đầu</label>
                            <input type="time" name="new_start" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Giờ kết thúc</label>
                            <input type="time" name="new_end" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Phòng</label>
                            <input type="text" name="new_room" class="form-control" placeholder="Phòng">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Lý do / Ghi chú</label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="Mô tả lý do cần thay đổi" required></textarea>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" name="submit_request" class="btn btn-primary">Gửi yêu cầu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="">-- Tất cả --</option>
                <option value="Sắp diễn ra" <?= $filter_status === 'Sắp diễn ra' ? 'selected' : '' ?>>Sắp diễn ra</option>
                <option value="Đang diễn ra" <?= $filter_status === 'Đang diễn ra' ? 'selected' : '' ?>>Đang diễn ra</option>
                <option value="Đã kết thúc" <?= $filter_status === 'Đã kết thúc' ? 'selected' : '' ?>>Đã kết thúc</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Ngày</label>
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($filter_date) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Lớp</label>
            <input type="text" name="class" class="form-control" placeholder="Tên lớp" value="<?= htmlspecialchars($filter_class) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Khóa học</label>
            <input type="text" name="course" class="form-control" placeholder="Tên khóa học" value="<?= htmlspecialchars($filter_course) ?>">
        </div>

        <div class="col-md-12 text-end">
            <button class="btn btn-primary"><i class="bi bi-filter-circle"></i> Lọc</button>
            <a href="teacher_schedule.php" class="btn btn-secondary">Xóa bộ lọc</a>
        </div>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Ngày</th>
                    <th>Giờ</th>
                    <th>Phòng</th>
                    <th>Lớp</th>
                    <th>Khóa học</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($filtered_schedules as $s): ?>
                <tr class="<?= $s['conflict'] ? 'table-danger' : '' ?>">
                    <td><?= date('d/m/Y', strtotime($s['schedule_date'])) ?></td>
                    <td><?= $s['start_time'] ?> - <?= $s['end_time'] ?></td>
                    <td><?= $s['room'] ?></td>
                    <td><?= $s['class_name'] ?></td>
                    <td><?= $s['course_name'] ?></td>
                    <td>
                        <?php if ($s['status'] === "Sắp diễn ra"): ?>
                            <span class="badge bg-info">Sắp diễn ra</span>
                        <?php elseif ($s['status'] === "Đang diễn ra"): ?>
                            <span class="badge bg-success">Đang diễn ra</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Đã kết thúc</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#viewModal<?= $s['schedule_id'] ?>">
                            Xem
                        </button>
                    </td>
                </tr>

                <!-- MODAL -->
                <div class="modal fade" id="viewModal<?= $s['schedule_id'] ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Chi tiết buổi học</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><b>Khóa học:</b> <?= $s['course_name'] ?></p>
                                <p><b>Lớp:</b> <?= $s['class_name'] ?></p>
                                <p><b>Ngày:</b> <?= $s['schedule_date'] ?></p>
                                <p><b>Giờ:</b> <?= $s['start_time'] ?> - <?= $s['end_time'] ?></p>
                                <p><b>Phòng:</b> <?= $s['room'] ?></p>

                                <?php if ($s['conflict']): ?>
                                    <p class="text-danger"><b>Cảnh báo:</b> Buổi này đang bị trùng giờ!</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
