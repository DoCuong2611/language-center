<?php
require_once '../core/db_connect.php';
$conn = getDbConnection();
session_start();

// Lấy danh sách học viên có duyệt khóa học
$students = $conn->query("
    SELECT DISTINCT u.user_id, u.fullname
    FROM users u
    JOIN enrollments e ON e.student_id = u.user_id
    WHERE e.status = 'approved'
");

// Nếu chọn học viên, lấy khóa học đã duyệt
$selected_student = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$courses = [];
if ($selected_student) {
    $stmt = $conn->prepare("
        SELECT DISTINCT c.course_id, c.course_name
        FROM enrollments e
        JOIN classes cl ON e.class_id = cl.class_id
        JOIN courses c ON cl.course_id = c.course_id
        WHERE e.student_id = ? AND e.status = 'approved'
    ");
    $stmt->bind_param("i", $selected_student);
    $stmt->execute();
    $courses = $stmt->get_result();
}

// Danh sách chứng chỉ đã cấp
$list = $conn->query("
    SELECT cf.id, cf.certificate_code, cf.issue_date, cf.status,
           u.fullname AS student_name, cs.course_name
    FROM certificates cf
    JOIN users u ON cf.student_id = u.user_id
    JOIN courses cs ON cf.course_id = cs.course_id
    ORDER BY cf.issue_date DESC
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý chứng chỉ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include '../includes/header.php'; ?>

<div class="d-flex">
  <?php include '../includes/sidebar_admin.php'; ?>

  <div class="container-fluid p-4">
    <h3 class="mb-4"><i class="bi bi-file-earmark-text"></i> Quản lý chứng chỉ</h3>

    <!-- Thông báo -->
    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php elseif (!empty($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <!-- Form cấp chứng chỉ -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white fw-bold">
        <i class="bi bi-plus-circle"></i> Cấp chứng chỉ mới
      </div>
      <div class="card-body">
        <form action="../handle/admin_certificate_add.php" method="POST">
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Học viên</label>
              <select class="form-select" name="student_id" onchange="window.location='?student_id='+this.value">
                <option value="">-- Chọn học viên --</option>
                <?php while ($s = $students->fetch_assoc()): ?>
                  <option value="<?= $s['user_id'] ?>" <?= $selected_student == $s['user_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['fullname']) ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Khóa học</label>
              <select class="form-select" name="course_id" required>
                <option value="">-- Chọn khóa học --</option>
                <?php if (!empty($courses)): ?>
                  <?php while ($c = $courses->fetch_assoc()): ?>
                    <option value="<?= $c['course_id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
                  <?php endwhile; ?>
                <?php endif; ?>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Mã chứng chỉ</label>
              <input type="text" name="certificate_code" class="form-control" placeholder="VD: FIT-A1-0005" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Ngày cấp</label>
              <input type="date" name="issue_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
          </div>

          <button type="submit" name="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Cấp chứng chỉ
          </button>
        </form>
      </div>
    </div>

    <!-- Danh sách chứng chỉ -->
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white fw-bold">
        <i class="bi bi-list-ul"></i> Danh sách chứng chỉ
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Học viên</th>
              <th>Khóa học</th>
              <th>Ngày cấp</th>
              <th>Mã chứng chỉ</th>
              <th>Trạng thái</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($list->num_rows > 0): $i = 1; ?>
              <?php while ($r = $list->fetch_assoc()): ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= htmlspecialchars($r['student_name']) ?></td>
                  <td><?= htmlspecialchars($r['course_name']) ?></td>
                  <td><?= htmlspecialchars($r['issue_date']) ?></td>
                  <td><?= htmlspecialchars($r['certificate_code']) ?></td>
                  <td>
                    <span class="badge bg-<?= $r['status'] === 'issued' ? 'success' : 'danger' ?>">
                      <?= $r['status'] === 'issued' ? 'Đã cấp' : 'Đã thu hồi' ?>
                    </span>
                  </td>
                  <td>
                    <a href="../handle/admin_certificate_delete.php?id=<?= $r['id'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Bạn có chắc muốn xóa chứng chỉ này không?')">
                      <i class="bi bi-trash"></i> Xóa
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center text-muted">Chưa có chứng chỉ nào.</td></tr>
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
