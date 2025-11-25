<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

// --- Tìm kiếm ---
$search = trim($_GET['search'] ?? '');
$searchCondition = '';
if ($search !== '') {
    $safeSearch = $conn->real_escape_string($search);
    $searchCondition = "AND (u.username LIKE '%$safeSearch%' 
                         OR u.fullname LIKE '%$safeSearch%' 
                         OR s.student_name LIKE '%$safeSearch%' 
                         OR u.email LIKE '%$safeSearch%')";
}

// --- Lấy danh sách học viên ---
$sql = "
SELECT 
    s.student_id,
    s.student_name,
    s.phone,
    u.username,
    u.email,
    u.fullname
FROM users u
LEFT JOIN students s ON u.user_id = s.user_id
WHERE u.role = 'student' $searchCondition
ORDER BY s.student_name ASC
";
$result = $conn->query($sql);

// --- Thông báo (nếu có) ---
$success = $_GET['success'] ?? '';
$updated = $_GET['updated'] ?? '';
$deleted = $_GET['deleted'] ?? '';
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Học viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
  <style>
    .table th, .table td { vertical-align: middle; }
  </style>
</head>
<body>
  <?php include("../includes/header.php"); ?>
  <div class="d-flex">
    <?php include("../includes/sidebar_admin.php"); ?>
    <div class="container-fluid p-4">

      <h4 class="text-primary mb-3">
        <i class="bi bi-people-fill"></i> Quản lý Học viên
      </h4>

      <?php if ($success): ?>
        <div class="alert alert-success">✅ Thêm học viên thành công.</div>
      <?php elseif ($updated): ?>
        <div class="alert alert-success">✅ Cập nhật học viên thành công.</div>
      <?php elseif ($deleted): ?>
        <div class="alert alert-success">🗑️ Xóa học viên thành công.</div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Thanh tìm kiếm -->
      <form method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Tìm theo tên, username hoặc email..." 
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Tìm kiếm
        </button>
      </form>

      <!-- Bảng danh sách -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Họ tên</th>
              <th>Username</th>
              <th>Email</th>
              <th>Điện thoại</th>
              <th class="text-center">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): 
              $i = 1;
              while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['student_name'] ?: $row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone'] ? $row['phone'] : 'Chưa cập nhật') ?></td>
                <td class="text-center">
                  <a href="student_form.php?action=edit&id=<?= $row['student_id'] ?>" 
                     class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                  <form action="../handle/student_handle.php?action=delete" method="POST" 
                        class="d-inline" 
                        onsubmit="return confirm('Bạn có chắc muốn xóa học viên này không?');">
                    <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endwhile; else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">Không tìm thấy học viên nào.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</body>
</html>
