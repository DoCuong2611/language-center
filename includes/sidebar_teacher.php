<?php
// includes/sidebar_teacher.php
require_once __DIR__ . '/../core/config.php';
$baseURL = BASE_URL;
?>
<nav class="sidebar bg-white shadow-sm p-3" style="width: 250px; min-height: 100vh;">
  <div class="text-center mb-4">
    <i class="bi bi-mortarboard-fill display-5 text-primary"></i>
    <h5 class="mt-2">Giáo viên</h5>
    <hr>
  </div>

  <ul class="nav flex-column">
    <li class="nav-item mb-2">
      <a href="<?= $baseURL ?>/modules/teacher_dashboard.php"
         class="nav-link d-flex align-items-center text-dark">
        <i class="bi bi-speedometer2 me-2"></i> Bảng điều khiển
      </a>
    </li>

    <li class="nav-item mb-2">
      <a href="<?= $baseURL ?>/modules/teacher_schedule.php"
         class="nav-link d-flex align-items-center text-dark">
        <i class="bi bi-calendar-week me-2"></i> Lịch giảng dạy
      </a>
    </li>

    <li class="nav-item mb-2">
      <a href="<?= $baseURL ?>/modules/teacher_class.php"
         class="nav-link d-flex align-items-center text-dark">
        <i class="bi bi-easel2 me-2"></i> Lớp học
      </a>
    </li>

    <li class="nav-item mb-2">
      <a href="<?= $baseURL ?>/modules/teacher_course.php"
         class="nav-link d-flex align-items-center text-dark">
        <i class="bi bi-book-half me-2"></i> Khóa học
      </a>
    </li>

    <li class="nav-item mb-2">
      <a href="<?= $baseURL ?>/modules/teacher_profile.php"
         class="nav-link d-flex align-items-center text-dark">
        <i class="bi bi-person-lines-fill me-2"></i> Hồ sơ cá nhân
      </a>
    </li>

    <li class="nav-item mt-4">
      <a href="<?= $baseURL ?>/handle/logout_handle.php" class="nav-link text-danger d-flex align-items-center">
        <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
      </a>
    </li>
  </ul>
</nav>
