<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

$id = $_GET['course_id'] ?? null;
$editing = false;
$course = ['course_name' => '', 'status' => 'Đang mở lớp', 'duration' => '', 'description' => ''];

if ($id) {
    $editing = true;
    $stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $course = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $editing ? 'Sửa' : 'Thêm' ?> Khóa học</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>
  <div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>
    <div class="container-fluid p-4">
      <h4 class="text-primary mb-3"><i class="bi bi-journal-text"></i> <?= $editing ? 'Sửa khóa học' : 'Thêm khóa học' ?></h4>
      <form method="POST" action="../handle/course_handle.php" class="col-md-6">
        <input type="hidden" name="course_id" value="<?= htmlspecialchars($id ?? '') ?>">

        <div class="mb-3">
          <label class="form-label">Tên khóa học</label>
          <input type="text" name="course_name" class="form-control" required value="<?= htmlspecialchars($course['course_name'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Thời lượng (số buổi)</label>
          <input type="number" min="0" name="duration" class="form-control" value="<?= htmlspecialchars($course['duration'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Mô tả (sẽ hiển thị cho học viên)</label>
          <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Trạng thái khóa học</label>
          <select name="status" class="form-control">
            <option value="Đang mở lớp" <?= ($course['status'] ?? '') === 'Đang mở lớp' ? 'selected' : '' ?>>Đang mở lớp</option>
            <option value="Đã bắt đầu" <?= ($course['status'] ?? '') === 'Đã bắt đầu' ? 'selected' : '' ?>>Đã bắt đầu</option>
            <option value="Đã kết thúc" <?= ($course['status'] ?? '') === 'Đã kết thúc' ? 'selected' : '' ?>>Đã kết thúc</option>
          </select>
        </div>

        <button type="submit" name="save" class="btn btn-primary">Lưu khóa học</button>
        <a href="course.php" class="btn btn-secondary">Quay lại</a>
      </form>
    </div>
  </div>
</body>
</html>