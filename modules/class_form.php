<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? 'add';
$class = null;

// Lấy danh sách khóa + giáo viên
$courses = $conn->query("SELECT course_id, course_name FROM courses ORDER BY course_name");
// Use teacher_name column if available
$teachers = $conn->query("SELECT teacher_id, teacher_name, user_id FROM teachers ORDER BY teacher_name");

if ($action === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM classes WHERE class_id = $id");
    if ($result && $result->num_rows > 0) {
        $class = $result->fetch_assoc();
    } else {
        header("Location: class.php?error=Không+tìm+thấy");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $action === 'add' ? 'Thêm Lớp học' : 'Sửa Lớp học' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
  <?php include("../includes/header.php"); ?>
  <div class="d-flex">
    <?php include("../includes/sidebar_admin.php"); ?>
    <div class="container-fluid p-4">
      <h3 class="text-primary mb-4">
        <?= $action === 'add' ? 'Thêm Lớp học' : 'Sửa: ' . htmlspecialchars($class['class_name']) ?>
      </h3>

  <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars(urldecode($_GET['error'])) ?></div>
      <?php endif; ?>

      <form action="../handle/class_handle.php?action=<?= $action ?>" 
            method="POST" 
            class="row g-3"
            onsubmit="return confirm('Bạn có chắc muốn <?= $action === 'add' ? 'thêm' : 'cập nhật' ?> lớp học này?')">
        <?php if ($action === 'edit'): ?>
          <input type="hidden" name="class_id" value="<?= $class['class_id'] ?>">
        <?php endif; ?>

        <div class="col-md-6">
          <label class="form-label">Tên lớp</label>
          <input type="text" name="class_name" class="form-control" 
                 value="<?= $class['class_name'] ?? '' ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phòng học</label>
          <input type="text" name="room" class="form-control" 
                 value="<?= $class['room'] ?? '' ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Khóa học</label>
          <select name="course_id" class="form-select" required>
            <option value="">-- Chọn khóa --</option>
            <?php while ($c = $courses->fetch_assoc()): ?>
              <option value="<?= $c['course_id'] ?>" 
                <?= (isset($class) && $class['course_id'] == $c['course_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['course_name']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Giáo viên</label>
          <select name="teacher_id" class="form-select" required>
            <option value="">-- Chọn GV --</option>
            <?php 
            $teachers->data_seek(0); // reset pointer
            while ($t = $teachers->fetch_assoc()): 
            ?>
              <option value="<?= $t['teacher_id'] ?>" 
                <?= (isset($class) && $class['teacher_id'] == $t['teacher_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['teacher_name'] ?? $t['user_id']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-12">
          <button type="submit" class="btn <?= $action === 'add' ? 'btn-success' : 'btn-warning' ?>">
            <?= $action === 'add' ? 'Thêm' : 'Cập nhật' ?>
          </button>
          <a href="class.php" class="btn btn-secondary">Quay lại</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>