<?php
require_once '../core/db_connect.php';
session_start();
$conn = getDbConnection();

// Lấy danh sách giáo viên
$query = "
    SELECT t.teacher_id, t.teacher_name, t.phone, t.nationality, t.salary, t.qualification, u.email
    FROM teachers t
    LEFT JOIN users u ON t.user_id = u.user_id
    ORDER BY t.teacher_name ASC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Giáo viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<?php include '../includes/header.php'; ?>
<div class="d-flex">
  <?php include '../includes/sidebar_admin.php'; ?>

  <div class="container-fluid p-4">
    <h3 class="mb-4"><i class="bi bi-person-badge"></i> Quản lý Giáo viên</h3>

    <!-- Bảng danh sách -->
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Họ tên</th>
              <th>Email</th>
              <th>Trình độ chuyên môn</th>
              <th>Quốc tịch</th>
              <th>Lương</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): $i = 1; ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                  <td><?= htmlspecialchars($row['email'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($row['qualification'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($row['nationality']) ?></td>
                  <td><?= number_format($row['salary'], 0, ',', '.') ?>đ</td>
                  <td>
                    <a href="teacher_form.php?action=edit&id=<?= $row['teacher_id'] ?>" 
                       class="btn btn-warning btn-sm">
                       <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="../handle/teacher_handle.php?action=delete&id=<?= $row['teacher_id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc muốn xóa giáo viên này không?');">
                       <i class="bi bi-trash"></i>
                    </a>
                    <a href="../modules/schedule.php?teacher_id=<?= $row['teacher_id'] ?>" 
                       class="btn btn-info btn-sm text-white">
                       <i class="bi bi-calendar-week"></i> Xem lịch dạy
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-3">
                  Chưa có giáo viên nào.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
