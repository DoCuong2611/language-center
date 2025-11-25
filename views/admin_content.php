<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../views/home.php");
    exit();
}

$user = $_SESSION['user'];

// Gọi file xử lý dữ liệu
$dashboardData = include(__DIR__ . '/../handle/admin_dashboard.php');

extract($dashboardData); // tạo biến từ mảng: $countUsers, $dataPoints, v.v.
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - FIT Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
  <style>
    .bar-container { height: 200px; display: flex; align-items: flex-end; gap: 6px; }
    .bar {
      background-color: #0d6efd;
      border-radius: 4px 4px 0 0;
      width: 6%;
      min-width: 20px;
    }
    .bar-label { font-size: 0.8rem; text-align: center; }
  </style>
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex">
  <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>

  <main class="flex-fill p-4 bg-light">
    <h3 class="mb-3"><i class="bi bi-speedometer2"></i> Bảng điều khiển quản trị</h3>
    <p>Xin chào, <strong><?= htmlspecialchars($user['username']) ?></strong> 👋</p>

    <!-- Thống kê tổng -->
    <div class="row g-4 mb-4">
      <div class="col-md-3"><div class="card p-3 shadow-sm text-center border-0">
        <i class="bi bi-people-fill text-primary fs-1"></i>
        <h5>Người dùng</h5><p class="fw-bold"><?= $countUsers ?> tài khoản</p>
      </div></div>
      <div class="col-md-3"><div class="card p-3 shadow-sm text-center border-0">
        <i class="bi bi-person-workspace text-success fs-1"></i>
        <h5>Giáo viên</h5><p class="fw-bold"><?= $countTeachers ?> người</p>
      </div></div>
      <div class="col-md-3"><div class="card p-3 shadow-sm text-center border-0">
        <i class="bi bi-person-fill text-warning fs-1"></i>
        <h5>Học viên</h5><p class="fw-bold"><?= $countStudents ?> người</p>
      </div></div>
      <div class="col-md-3"><div class="card p-3 shadow-sm text-center border-0">
        <i class="bi bi-journal-bookmark text-danger fs-1"></i>
        <h5>Khóa học</h5><p class="fw-bold"><?= $countCourses ?> khóa</p>
      </div></div>
    </div>

    <!-- Biểu đồ tĩnh -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <h5><i class="bi bi-bar-chart-line"></i> Học viên đăng ký theo tháng</h5>
        <div class="bar-container mt-3">
          <?php foreach ($dataPoints as $month => $value): ?>
            <?php $height = ($value / $maxValue) * 180 + 10; ?>
            <div class="text-center" style="flex:1;">
              <div class="bar" style="height: <?= $height ?>px;"></div>
              <div class="bar-label">T<?= $month ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Top 5 khóa học -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <h5><i class="bi bi-trophy-fill"></i> Top 5 khóa học có nhiều học viên nhất</h5>
        <table class="table table-striped mt-3">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Tên khóa học</th>
              <th>Số học viên</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; foreach ($topCourses as $course): ?>
              <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($course['course_name']) ?></td>
                <td><?= $course['total_students'] ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($topCourses)): ?>
              <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Hoạt động gần đây -->
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h5><i class="bi bi-clock-history"></i> Hoạt động gần đây</h5>
        <ul class="list-group list-group-flush small mt-2">
          <li class="list-group-item">👩‍🏫 Giáo viên A tạo lớp mới “IELTS 1”</li>
          <li class="list-group-item">👨‍🎓 Học viên B đăng ký “TOEIC 2”</li>
          <li class="list-group-item">📘 Khóa học “Speaking Basic” vừa khai giảng</li>
        </ul>
      </div>
    </div>
  </main>
</div>
</body>
</html>
