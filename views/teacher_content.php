<?php
session_start();
require_once(__DIR__ . '/../core/db_connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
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
  <title>Teacher Dashboard - FIT Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex">
  <?php include __DIR__ . '/../includes/sidebar_teacher.php'; ?>

  <main class="flex-fill p-4 bg-light">
    <h3 class="mb-4"><i class="bi bi-speedometer2"></i> Bảng điều khiển giáo viên</h3>
    <p>Xin chào, <strong><?php echo htmlspecialchars($user['username']); ?></strong> 👋</p>

    <?php
    $teacher = $conn->query("
        SELECT t.*, u.fullname, u.email 
        FROM teachers t 
        JOIN users u ON u.user_id = t.user_id
        WHERE u.username = '{$user['username']}'
    ")->fetch_assoc();

    $classes = $conn->query("
        SELECT COUNT(*) AS total FROM classes WHERE teacher_id = '{$teacher['teacher_id']}'
    ")->fetch_assoc()['total'] ?? 0;
    ?>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="card p-3 shadow-sm">
          <h5>Thông tin cá nhân</h5>
          <p>Họ tên: <?php echo htmlspecialchars($teacher['fullname']); ?></p>
          <p>Email: <?php echo htmlspecialchars($teacher['email']); ?></p>
          <p>Lương: <?php echo number_format($teacher['salary']); ?>đ</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card p-3 shadow-sm text-center">
          <i class="bi bi-easel2 text-success fs-1"></i>
          <h5 class="mt-2">Lớp đang dạy</h5>
          <p class="fs-4"><?php echo $classes; ?> lớp</p>
        </div>
      </div>
    </div>
  </main>
</div>

</body>
</html>
