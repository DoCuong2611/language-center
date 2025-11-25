<?php
require_once("../core/auth.php");
require_once("../core/user_function.php");
checkAdminAuth();

$action = $_GET['action'] ?? 'add';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;
if ($action === 'edit' && $id > 0) {
    $user = getUserById($id);
    if (!$user) {
        header("Location: user_management.php?error=Không+tìm+thấy");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $action === 'add' ? 'Thêm người dùng' : 'Sửa người dùng' ?></title>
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
      <h3 class="text-primary mb-4"><?= $action === 'add' ? 'Thêm người dùng' : 'Sửa người dùng' ?></h3>

      <form action="../handle/user_handle.php?action=<?= $action === 'add' ? 'add' : 'update' ?>" method="POST" class="row g-3">
        <?php if ($action === 'edit'): ?>
          <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
        <?php endif; ?>

        <div class="col-md-6">
          <label class="form-label">Tên đăng nhập</label>
          <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Họ và tên</label>
          <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
        </div>

        <?php if ($action === 'add'): ?>
        <div class="col-md-6">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <?php endif; ?>

        <div class="col-md-6">
          <label class="form-label">Vai trò</label>
          <select name="role" class="form-select">
            <option value="student" <?= ($user['role'] ?? '') === 'student' ? 'selected' : '' ?>>student</option>
            <option value="teacher" <?= ($user['role'] ?? '') === 'teacher' ? 'selected' : '' ?>>teacher</option>
            <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>admin</option>
          </select>
        </div>

        <div class="col-12">
          <button type="submit" class="btn <?= $action === 'add' ? 'btn-success' : 'btn-warning' ?>">
            <?= $action === 'add' ? 'Thêm' : 'Cập nhật' ?>
          </button>
          <a href="user_management.php" class="btn btn-secondary">Quay lại</a>

          <?php if ($action === 'edit'): ?>
            <!-- Delete button: submits to user_handle.php?action=delete -->
            <form method="POST" action="../handle/user_handle.php?action=delete" class="d-inline ms-2" onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này không?');">
              <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
              <button type="submit" class="btn btn-danger">Xóa</button>
            </form>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
