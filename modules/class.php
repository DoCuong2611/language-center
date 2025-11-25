<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "
  SELECT c.*, co.course_name, COALESCE(t.teacher_name, u.fullname, t.user_id) as teacher_name
  FROM classes c
  JOIN courses co ON c.course_id = co.course_id
  LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
  LEFT JOIN users u ON t.user_id = u.user_id";

if (!empty($search)) {
    $search_param = '%' . $conn->real_escape_string($search) . '%';
    $sql .= " WHERE c.class_name LIKE '$search_param' OR co.course_name LIKE '$search_param'";
}

$sql .= " ORDER BY c.class_id DESC";

$classes = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Lớp học</title>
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
      <!-- Tiêu đề -->
      <div class="mb-3">
        <h3 class="text-primary fw-bold mb-0 d-flex align-items-center gap-2">
          <i class="bi bi-journal-bookmark"></i>
            Quản lý Lớp học
        </h3>
      </div>

      <!-- Hàng chức năng -->
      <div class="row align-items-center mb-4">
        <!-- Cột trái: nút thêm lớp -->
        <div class="col-md-2 col-sm-12 mb-2 mb-md-0">
          <a href="class_form.php?action=add" class="btn btn-success d-flex align-items-center gap-2 justify-content-center">
            <i class="bi bi-plus-circle"></i>
              Thêm lớp
          </a>
        </div>

        <!-- Cột giữa: khoảng trắng -->
        <div class="col-md-4 d-none d-md-block"></div>

        <!-- Cột phải: thanh tìm kiếm -->
        <div class="col-md-6 col-sm-12">
          <form method="GET" class="w-100">
            <div class="input-group">
              <input type="text" name="search" class="form-control border-dark" placeholder="Tìm theo tên lớp, khóa học..." value="<?= htmlspecialchars($search) ?>">
              <button type="submit" class="btn btn-dark">
                <i class="bi bi-search"></i>
              </button>
              <?php if (!empty($search)): ?>
                <a href="class.php" class="btn btn-outline-secondary">
                  <i class="bi bi-x"></i>
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Thêm thành công!</div>
      <?php elseif (isset($_GET['updated'])): ?>
        <div class="alert alert-success">Cập nhật thành công!</div>
      <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Xóa thành công!</div>
      <?php endif; ?>

      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-light">
            <tr>
              <th>Lớp</th>
              <th>Phòng</th>
              <th>Khóa học</th>
              <th>Giáo viên</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($cls = $classes->fetch_assoc()): ?>
              <tr>
                <td><strong><?= htmlspecialchars($cls['class_name']) ?></strong></td>
                <td><?= htmlspecialchars($cls['room']) ?></td>
                <td><?= htmlspecialchars($cls['course_name']) ?></td>
                <td><?= htmlspecialchars($cls['teacher_name']) ?></td>
                <td>
            <a href="class_view.php?class_id=<?= $cls['class_id'] ?>" 
                     class="btn btn-sm btn-info">Xem</a>
            <a href="class_form.php?action=edit&id=<?= $cls['class_id'] ?>" 
                     class="btn btn-sm btn-warning">Sửa</a>
            <a href="../handle/class_handle.php?action=delete&id=<?= $cls['class_id'] ?>" 
                     class="btn btn-sm btn-danger" 
                     onclick="return confirm('Xóa lớp này?')">Xóa</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>