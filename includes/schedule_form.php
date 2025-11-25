<?php
require_once("../../core/db_connect.php");
require_once("../../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? 'add';
$id = $_GET['id'] ?? null;

// Get list of classes for dropdown
$classes = $conn->query("SELECT class_id, class_name FROM classes ORDER BY class_name");

// Nếu là edit thì lấy dữ liệu hiện có để hiển thị lên form
$schedule = [
    'schedule_date' => '',
    'start_time' => '',
    'end_time' => '',
    'room' => '',
    'class_id' => ''
];

if ($action === 'edit' && $id) {
    $result = $conn->query("SELECT * FROM schedule WHERE schedule_id = $id");
    if ($result && $result->num_rows > 0) {
        $schedule = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($action) ?> Lịch Học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
    <?php include("../../includes/header.php"); ?>
    <div class="d-flex">
        <?php include("../../includes/sidebar_admin.php"); ?>
        <div class="container-fluid p-4">
            <?php if ($action !== 'delete'): ?>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card shadow">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <?php if ($action === 'edit'): ?>
                                        <i class="bi bi-pencil-square"></i> Cập nhật Lịch Học
                                    <?php else: ?>
                                        <i class="bi bi-plus-circle"></i> Thêm Lịch Học Mới
                                    <?php endif; ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="../../handle/schedule_handle.php">
                                    <input type="hidden" name="action" value="<?= $action ?>">
                                    <?php if ($id): ?>
                                        <input type="hidden" name="schedule_id" value="<?= $id ?>">
                                    <?php endif; ?>

                                    <div class="mb-3">
                                        <label class="form-label">Ngày học:</label>
                                        <input type="date" name="schedule_date" class="form-control" 
                                               value="<?= htmlspecialchars($schedule['schedule_date']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Giờ bắt đầu:</label>
                                        <input type="time" name="start_time" class="form-control" 
                                               value="<?= htmlspecialchars($schedule['start_time']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Giờ kết thúc:</label>
                                        <input type="time" name="end_time" class="form-control" 
                                               value="<?= htmlspecialchars($schedule['end_time']) ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Phòng học:</label>
                                        <input type="text" name="room" class="form-control" 
                                               value="<?= htmlspecialchars($schedule['room']) ?>" 
                                               placeholder="VD: A101" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Lớp học:</label>
                                        <select name="class_id" class="form-select" required>
                                            <option value="">-- Chọn lớp học --</option>
                                            <?php while ($class = $classes->fetch_assoc()): ?>
                                                <option value="<?= $class['class_id'] ?>" 
                                                    <?= ($schedule['class_id'] == $class['class_id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($class['class_name']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i>
                                            <?= $action === 'edit' ? 'Cập nhật' : 'Lưu' ?>
                                        </button>
                                        <a href="../../modules/schedules/schedule.php" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left"></i> Quay lại
                                        </a>
                                        <?php if ($action === 'edit'): ?>
                                            <button type="submit" formaction="../../handle/schedule_handle.php?action=delete" 
                                                    class="btn btn-danger ms-auto"
                                                    onclick="return confirm('Bạn có chắc muốn xóa lịch học này?');">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <div class="row justify-content-center mt-5">
                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-body text-center">
                                <h4 class="text-danger mb-4">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    Xác nhận xóa
                                </h4>
                                <p class="mb-4">Bạn có chắc muốn xóa lịch học này không?</p>
                                <form method="POST" action="../../handle/schedule_handle.php">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="schedule_id" value="<?= $id ?>">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash"></i> Xóa
                                        </button>
                                        <a href="../../modules/schedules/schedule.php" class="btn btn-secondary">
                                            <i class="bi bi-x-circle"></i> Hủy
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
