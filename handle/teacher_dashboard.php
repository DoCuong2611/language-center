<?php
// views/dashboard.php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php'; // auth.php will redirect to login if not logged in

// Ensure session and user from auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
if (!$user) {
    redirect_to('views/home.php');
}
$username = $user['username'];
$role = $user['role'];
$page = $_GET['page'] ?? 'dashboard';

$conn = getDbConnection();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - FIT Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
  <?php include_view('includes/header.php'); ?>

  <div class="dashboard-container d-flex">
    <?php
      switch ($role) {
        case 'admin':
          include_view('includes/sidebar_admin.php');
          break;
        case 'teacher':
          include_view('includes/sidebar_teacher.php');
          break;
        case 'student':
          include_view('includes/sidebar_student.php');
          break;
        default:
          include_view('includes/sidebar_student.php');
          break;
      }
    ?>

    <main class="main-content p-4 flex-fill bg-light">
      <?php
      // Admin dashboard
      if ($role === 'admin' && $page === 'dashboard') {
          $countUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
          $countTeachers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='teacher'")->fetch_assoc()['total'];
          $countStudents = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'")->fetch_assoc()['total'];
          $countCourses = $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'];
          ?>
          <div class="row g-4 justify-content-center">
            <div class="col-md-3">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                <i class="bi bi-person-fill-gear display-5 mb-2 text-primary"></i>
                <h5>Người dùng</h5>
                <p><?php echo $countUsers; ?> tài khoản</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                <i class="bi bi-person-workspace display-5 mb-2 text-success"></i>
                <h5>Giáo viên</h5>
                <p><?php echo $countTeachers; ?> người</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                <i class="bi bi-people-fill display-5 mb-2 text-warning"></i>
                <h5>Học viên</h5>
                <p><?php echo $countStudents; ?> người</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="info-card shadow-sm p-4 rounded-4 text-center bg-white">
                <i class="bi bi-book-half display-5 mb-2 text-danger"></i>
                <h5>Khóa học</h5>
                <p><?php echo $countCourses; ?> khóa</p>
              </div>
            </div>
          </div>
      <?php
      } elseif ($role === 'teacher') {
        // teacher dashboard content
        // Fetch teacher info by session username
        $teacherInfo = $conn->query("
            SELECT t.*, u.fullname, u.email
            FROM teachers t
            JOIN users u ON t.user_id = u.user_id
            WHERE u.username = '{$username}'
        ")->fetch_assoc();

        // show simple teacher dashboard if page == dashboard
        if ($page === 'dashboard') {
            $teachingClasses = $conn->query("SELECT COUNT(*) as total FROM classes WHERE teacher_id = '{$teacherInfo['teacher_id']}'")->fetch_assoc()['total'] ?? 0;
            $upcomingSchedules = $conn->query("
                SELECT s.*, c.class_name
                FROM schedules s
                JOIN classes c ON s.class_id = c.class_id
                WHERE c.teacher_id = '{$teacherInfo['teacher_id']}'
                AND s.schedule_date >= CURDATE()
                ORDER BY s.schedule_date ASC, s.start_time ASC
                LIMIT 5
            ");
            ?>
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
                                    <?php while ($schedule = $upcomingSchedules->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($schedule['schedule_date'])) ?></td>
                                            <td><?= date('H:i', strtotime($schedule['start_time'])) ?> - <?= date('H:i', strtotime($schedule['end_time'])) ?></td>
                                            <td><?= htmlspecialchars($schedule['class_name']) ?></td>
                                            <td><?= htmlspecialchars($schedule['room']) ?></td>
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
            <?php
        } else {
          // include other teacher modules by page value
          $allowed = ['schedule','class','student','course','profile'];
          if (in_array($page, $allowed)) {
              include ROOT_PATH . "/modules/{$page}.php";
          } else {
              echo '<div class="alert alert-warning">Trang không tồn tại!</div>';
          }
        }
      } elseif ($role === 'student') {
        echo '<p class="text-center">Chào mừng học viên ' . htmlspecialchars($username) . '!</p>';
      } else {
        echo '<div class="alert alert-warning">Quyền không hợp lệ.</div>';
      }
      ?>
    </main>
  </div>
</body>
</html>
