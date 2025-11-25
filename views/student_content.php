<?php
session_start();
require_once(__DIR__ . '/../core/db_connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../views/home.php");
    exit();
}

$conn = getDbConnection();
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard - FIT Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex">
  <?php include __DIR__ . '/../includes/sidebar_student.php'; ?>

  <main class="flex-fill p-4 bg-light">
    <h3 class="mb-4"><i class="bi bi-speedometer2"></i> Bảng điều khiển học viên</h3>
    <p>Xin chào, <strong><?php echo htmlspecialchars($user['username']); ?></strong> 👋</p>

    <?php
    $student = $conn->query("
    SELECT s.*, u.fullname, u.email 
    FROM users u 
    LEFT JOIN students s ON s.user_id = u.user_id 
    WHERE u.username = '{$user['username']}'
    ")->fetch_assoc();

    $studentId = $student['student_id'] ?? null;

    // Nếu chưa có bản ghi trong bảng students
    if (!$studentId) {
      $enrolledCourses = 0;
    } else {
      $countQuery = $conn->query("SELECT COUNT(*) AS total FROM enrollments WHERE student_id = '$studentId'");
      $enrolledCourses = $countQuery ? ($countQuery->fetch_assoc()['total'] ?? 0) : 0;
    }
    ?>

    <div class="card p-3 shadow-sm text-center">
      <i class="bi bi-book-half text-primary fs-1"></i>
      <h5 class="mt-2">Khóa học đã đăng ký</h5>
      <p class="fs-4"><?php echo $enrolledCourses; ?> khóa</p>
    </div>
  </main>
</div>

</body>
</html>
