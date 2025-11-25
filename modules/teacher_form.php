<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$action = $_GET['action'] ?? 'add';
$teacher = null;
$user_list = $conn->query("
  SELECT user_id, username, email 
  FROM users 
  WHERE role = 'teacher' 
  AND user_id NOT IN (SELECT user_id FROM teachers)
");

if ($action === 'edit' && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $teacher = $conn->query("
    SELECT t.*, u.username 
    FROM teachers t 
    JOIN users u ON t.user_id = u.user_id 
    WHERE teacher_id = $id
  ")->fetch_assoc();

  if (!$teacher) {
    header("Location: teacher.php?error=Không+tìm+thấy");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $action === 'add' ? 'Thêm Giáo viên' : 'Sửa Giáo viên' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
  <script>
    function deleteTeacher(teacherId) {
      if (confirm("Bạn có chắc muốn xóa giáo viên này không?")) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../handle/teacher_handle.php?action=delete';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'teacher_id';
        input.value = teacherId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
      }
    }
  </script>
</head>

<body>
  <?php include("../includes/header.php"); ?>
  <div class="d-flex">
    <?php include("../includes/sidebar_admin.php"); ?>
    <div class="container-fluid p-4">
      <h3 class="text-primary mb-4">
        <?= $action === 'add' ? '➕ Thêm Giáo viên Mới' : '✏️ Cập nhật: ' . htmlspecialchars($teacher['username']) ?>
      </h3>

      <form action="../handle/teacher_handle.php?action=<?= $action ?>" method="POST" class="row g-3">

        <?php if ($action === 'edit'): ?>
          <input type="hidden" name="teacher_id" value="<?= $teacher['teacher_id'] ?>">
        <?php endif; ?>

        <!-- Chọn tài khoản (khi thêm) -->
        <?php if ($action === 'add'): ?>
          <div class="col-md-6">
            <label class="form-label fw-bold">Tài khoản giáo viên</label>
            <select name="user_id" class="form-select" required>
              <option value="">-- Chọn tài khoản --</option>
              <?php while ($u = $user_list->fetch_assoc()): ?>
                <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['username']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
              <?php endwhile; ?>
            </select>
          </div>
        <?php else: ?>
          <div class="col-md-6">
            <label class="form-label fw-bold">Tài khoản</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($teacher['username']) ?>" readonly>
          </div>
        <?php endif; ?>

        <!-- Tên giáo viên -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Họ tên giáo viên</label>
          <input type="text" name="teacher_name" class="form-control"
                 value="<?= $teacher['teacher_name'] ?? '' ?>" placeholder="VD: Nguyễn Văn A" required>
        </div>

        <!-- Số điện thoại -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Số điện thoại</label>
          <input type="text" name="phone" class="form-control"
                 value="<?= $teacher['phone'] ?? '' ?>" placeholder="VD: 0912345678">
        </div>

        <!-- Địa chỉ -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Địa chỉ</label>
          <input type="text" name="address" class="form-control"
                 value="<?= $teacher['address'] ?? '' ?>" placeholder="VD: 123 Nguyễn Trãi, Hà Nội">
        </div>

        <!-- Quốc tịch -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Quốc tịch</label>
          <input type="text" name="nationality" class="form-control"
                 value="<?= $teacher['nationality'] ?? 'Việt Nam' ?>" required>
        </div>

        <!-- Trình độ chuyên môn -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Trình độ chuyên môn</label>
          <input type="text" name="qualification" class="form-control"
                 value="<?= $teacher['qualification'] ?? '' ?>" placeholder="VD: Thạc sĩ TESOL, Cử nhân Ngữ văn Anh..." required>
        </div>

        <!-- Lương -->
        <div class="col-md-6">
          <label class="form-label fw-bold">Lương (VNĐ)</label>
          <input type="number" name="salary" class="form-control"
                 value="<?= $teacher['salary'] ?? 0 ?>" min="0" required>
        </div>

        <!-- Nút thao tác -->
        <div class="col-12 mt-4">
          <button type="submit" class="btn <?= $action === 'add' ? 'btn-success' : 'btn-warning' ?>">
            <i class="bi <?= $action === 'add' ? 'bi-plus-circle' : 'bi-save' ?>"></i>
            <?= $action === 'add' ? 'Thêm giáo viên' : 'Cập nhật thông tin' ?>
          </button>
          <a href="teacher.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Quay lại
          </a>

          <?php if ($action === 'edit'): ?>
            <button type="button" class="btn btn-danger ms-2" 
                    onclick="deleteTeacher(<?= $teacher['teacher_id'] ?>)">
              <i class="bi bi-trash"></i> Xóa
            </button>
          <?php endif; ?>
        </div>

      </form>
    </div>
  </div>
</body>
</html>
