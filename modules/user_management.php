<?php
require_once("../core/db_connect.php");
require_once("../core/user_function.php");
require_once("../core/auth.php");
checkAdminAuth(); // Chỉ admin mới vào được

$conn = getDbConnection();

$search = '';
if (isset($_GET['search'])) {
  $search = trim($_GET['search']);
}

$sql = "SELECT * FROM users";
if (!empty($search)) {
  $search_param = '%' . $conn->real_escape_string($search) . '%';
  $sql .= " WHERE username LIKE '$search_param' OR fullname LIKE '$search_param' OR email LIKE '$search_param'";
}
$sql .= " ORDER BY user_id DESC";

$res = $conn->query($sql);
$users = [];
if ($res) {
  while ($row = $res->fetch_assoc()) {
    $users[] = $row;
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý người dùng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/header.css" rel="stylesheet">
</head>
<body>
  <?php include("../includes/header.php"); ?>
  <div class="d-flex">
    <?php include("../includes/sidebar_admin.php"); ?>

    <div class="container-fluid p-4">
      <h3 class="fw-bold mb-4 text-center text-primary">Quản lý người dùng</h3>

      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Thêm người dùng thành công.</div>
      <?php endif; ?>
      <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Cập nhật người dùng thành công.</div>
      <?php endif; ?>
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Xóa người dùng thành công.</div>
      <?php endif; ?>
      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars(urldecode($_GET['error'])) ?></div>
      <?php endif; ?>

      <div class="row align-items-center mb-4">
        <div class="col-md-2 col-sm-12 mb-2 mb-md-0">
          <a href="user_form.php?action=add" class="btn btn-success d-flex align-items-center gap-2 justify-content-center">
            <i class="bi bi-plus-circle"></i>
            Thêm người dùng
          </a>
        </div>

        <div class="col-md-4 d-none d-md-block"></div>

        <div class="col-md-6 col-sm-12">
          <form method="GET" class="w-100">
            <div class="input-group">
              <input type="text" name="search" class="form-control border-dark" placeholder="Tìm theo tên, email, username..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
              <button type="submit" class="btn btn-dark">
                <i class="bi bi-search"></i>
              </button>
              <?php if (!empty($_GET['search'])): ?>
                <a href="user_management.php" class="btn btn-outline-secondary">
                  <i class="bi bi-x"></i>
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <table class="table table-bordered table-hover align-middle text-center bg-white">
        <thead class="table-primary">
          <tr>
            <th>Tên đăng nhập</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
            <tr><td colspan="5" class="text-muted">Không có người dùng nào.</td></tr>
          <?php else: ?>
            <?php foreach ($users as $u): ?>
              <tr>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['fullname']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td>
                  <a href="user_form.php?action=edit&id=<?= $u['user_id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                  <form method="POST" action="../handle/user_handle.php?action=delete" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này không?');">
                    <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
