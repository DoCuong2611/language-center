<?php
// modules/teacher_dashboard.php
// DEV: bật lỗi tạm thời (bỏ hoặc tắt khi deploy)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

// đảm bảo session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// xác thực role teacher
$user = $_SESSION['user'] ?? null;
if (!$user || ($user['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$conn = getDbConnection();
$username = $user['username'];

// lấy thông tin giáo viên
$teacherInfo = $conn->query("
    SELECT t.*, u.fullname, u.email
    FROM teachers t
    JOIN users u ON t.user_id = u.user_id
    WHERE u.username = '{$username}'
")->fetch_assoc();

// lấy lịch sắp tới và số lớp
$teachingClasses = 0;
$upcomingSchedules = null;
if ($teacherInfo && isset($teacherInfo['teacher_id'])) {
    $teachingClasses = (int) $conn->query("SELECT COUNT(*) as total FROM classes WHERE teacher_id = '{$teacherInfo['teacher_id']}'")->fetch_assoc()['total'];
    $upcomingSchedules = $conn->query("
        SELECT s.*, c.class_name
        FROM schedules s
        JOIN classes c ON s.class_id = c.class_id
        WHERE c.teacher_id = '{$teacherInfo['teacher_id']}'
        AND s.schedule_date >= CURDATE()
        ORDER BY s.schedule_date ASC, s.start_time ASC
        LIMIT 10
    ");
}

// page selection (dashboard or profile)
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Giáo viên - FIT Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
</head>
<body>
  <?php include ROOT_PATH . '/includes/header.php'; ?>

  <div class="dashboard-container d-flex">
    <?php include ROOT_PATH . '/includes/sidebar_teacher.php'; ?>

    <main class="main-content p-4 flex-fill bg-light">
      <?php if ($page === 'dashboard'): ?>
      <div class="row g-4 mb-4">
          <div class="col-md-4">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                  <i class="bi bi-person-workspace display-5 mb-2 text-primary"></i>
                  <h5>Thông tin cá nhân</h5>
                  <p class="mb-1">Họ tên: <?= htmlspecialchars($teacherInfo['fullname'] ?? $username) ?></p>
                  <p class="mb-1">Email: <?= htmlspecialchars($teacherInfo['email'] ?? '') ?></p>
              </div>
          </div>
          <div class="col-md-4">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                  <i class="bi bi-easel2 display-5 mb-2 text-success"></i>
                  <h5>Lớp đang dạy</h5>
                  <p class="h3"><?= $teachingClasses ?> lớp</p>
              </div>
          </div>
          <div class="col-md-4">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                  <i class="bi bi-cash-stack display-5 mb-2 text-warning"></i>
                  <h5>Lương</h5>
                  <p class="h3"><?= number_format($teacherInfo['salary'] ?? 0) ?>đ</p>
              </div>
          </div>
      </div>

      <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
              <h5 class="card-title mb-0">
                  <i class="bi bi-calendar2-week"></i> Lịch dạy sắp tới
              </h5>
          </div>
          <div class="card-body">
              <?php if ($upcomingSchedules && $upcomingSchedules->num_rows > 0): ?>
                  <div class="table-responsive">
                      <table class="table table-hover">
                          <thead>
                              <tr>
                                  <th>Ngày</th>
                                  <th>Thời gian</th>
                                  <th>Lớp</th>
                                  <th>Phòng</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php while ($sch = $upcomingSchedules->fetch_assoc()): ?>
                                  <tr>
                                      <td><?= date('d/m/Y', strtotime($sch['schedule_date'])) ?></td>
                                      <td><?= date('H:i', strtotime($sch['start_time'])) ?> - <?= date('H:i', strtotime($sch['end_time'])) ?></td>
                                      <td><?= htmlspecialchars($sch['class_name']) ?></td>
                                      <td><?= htmlspecialchars($sch['room']) ?></td>
                                  </tr>
                              <?php endwhile; ?>
                          </tbody>
                      </table>
                  </div>
              <?php else: ?>
                  <div class="text-center text-muted py-3">
                      <i class="bi bi-calendar-x display-6"></i>
                      <p class="mt-2">Không có lịch dạy nào sắp tới</p>
                  </div>
              <?php endif; ?>
          </div>
      </div>
      <?php elseif ($page === 'profile'): ?>
        <div class="card mb-3">
          <div class="card-header">Hồ sơ cá nhân</div>
          <div class="card-body">
            <p><strong>Họ tên:</strong> <?= htmlspecialchars($teacherInfo['fullname'] ?? $username) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($teacherInfo['email'] ?? '') ?></p>
            <p><strong>Quốc tịch:</strong> <?= htmlspecialchars($teacherInfo['nationality'] ?? '') ?></p>
            <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($teacherInfo['phone'] ?? '') ?></p>
            <p><strong>Lương:</strong> <?= number_format($teacherInfo['salary'] ?? 0) ?>đ</p>
            <a href="<?= BASE_URL ?>/modules/teacher_form.php?action=edit&id=<?= $teacherInfo['teacher_id'] ?>" class="btn btn-warning">Chỉnh sửa hồ sơ</a>
          </div>
        </div>
      <?php else: ?>
        <div class="alert alert-warning">Trang không tồn tại</div>
      <?php endif; ?>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
