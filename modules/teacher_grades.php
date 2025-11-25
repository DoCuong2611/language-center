<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/core/db_connect.php';
require_once ROOT_PATH . '/core/auth.php';

// Ensure session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verify teacher role
$user = $_SESSION['user'] ?? null;
if (!$user || ($user['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

include ROOT_PATH . '/includes/header.php';
include ROOT_PATH . '/includes/sidebar_teacher.php';
include ROOT_PATH . '/handle/teacher_grades.php';
?>
<div class="container" style="margin-left:270px;">
  <h3 class="mt-4">🧾 Nhập điểm lớp <?= $class_id ?></h3>
  <table class="table table-bordered">
    <thead><tr><th>Học viên</th><th>Điểm</th><th>Lưu</th></tr></thead>
    <tbody>
      <?php while($r = $result->fetch_assoc()): ?>
      <tr>
        <form method="POST">
          <td><?= $r['student_name'] ?></td>
          <td><input type="number" name="score" step="0.01" value="<?= $r['score'] ?>" class="form-control"></td>
          <td>
            <input type="hidden" name="enrollment_id" value="<?= $r['enrollment_id'] ?>">
            <button class="btn btn-success btn-sm">Lưu</button>
          </td>
        </form>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
