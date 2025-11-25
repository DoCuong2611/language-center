<?php
require_once '../core/db_connect.php';
$conn = getDbConnection();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chi tiết chứng chỉ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
</head>
<body>
  <?php include '../includes/header.php'; ?>
  <div class="d-flex">
    <?php include '../includes/sidebar_admin.php'; ?>
    <div class="container-fluid p-4">

    <?php
    if (!isset($_GET['id'])) {
      echo '<div class="container mt-4 alert alert-danger">❌ Không tìm thấy chứng chỉ.</div>';
      include '../includes/footer.php';
      exit;
    }

    $id = intval($_GET['id']);

    $sql = "SELECT 
                c.id,
                c.certificate_code,
                c.issue_date,
                c.status,
          u.fullname AS student_name,
          u.email AS student_email,
          cs.course_name AS course_name,
          cs.description AS course_desc
            FROM certificates c
          INNER JOIN users u ON c.student_id = u.user_id
          INNER JOIN courses cs ON c.course_id = cs.course_id
            WHERE c.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

if ($result->num_rows === 0) {
  echo '<div class="container mt-4 alert alert-warning">⚠️ Không tìm thấy chứng chỉ này.</div>';
  include '../includes/footer.php';
  exit;
}

$row = $result->fetch_assoc();
?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>📄 Chi tiết chứng chỉ</h4>
    <a href="admin_certificate.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Quay lại
    </a>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="fw-bold">Tên học viên:</label>
          <div><?= htmlspecialchars($row['student_name']) ?></div>
        </div>
        <div class="col-md-6">
          <label class="fw-bold">Email:</label>
          <div><?= htmlspecialchars($row['student_email']) ?></div>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="fw-bold">Khóa học:</label>
          <div><?= htmlspecialchars($row['course_name']) ?></div>
        </div>
        <div class="col-md-6">
          <label class="fw-bold">Ngày cấp:</label>
          <div><?= htmlspecialchars($row['issue_date']) ?></div>
        </div>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Mã chứng chỉ:</label>
        <div class="text-primary fw-semibold"><?= htmlspecialchars($row['certificate_code']) ?></div>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Tình trạng:</label>
        <div>
          <?php if ($row['status'] === 'issued'): ?>
            <span class="badge bg-success">Đã cấp</span>
          <?php else: ?>
            <span class="badge bg-danger">Đã thu hồi</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Mô tả khóa học:</label>
        <div class="text-muted"><?= nl2br(htmlspecialchars($row['course_desc'])) ?></div>
      </div>
    </div>
  </div>
  </div> <!-- .container-fluid -->
  </div> <!-- .d-flex -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

