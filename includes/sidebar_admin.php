<?php
// Đặt base URL đúng thư mục gốc của dự án
$baseURL = "/language-center";
?>

<style>
  .sidebar {
    width: 230px;
    background: #0056b3;
    color: white;
    padding-top: 20px;
    height: 100vh;
  }

  .sidebar a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
  }

  .sidebar a:hover {
    background: #004099;
  }
</style>

<nav class="sidebar">
  <div class="sidebar-header text-center mb-3">
    <h5 class="fw-bold text-white">FIT Center</h5>
  </div>

  <ul class="list-unstyled px-2">
    <li>
      <a href="../views/admin_content.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
      </a>
    </li>

    <li>
      <a href="../modules/user_management.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-people me-2"></i>Quản lý người dùng
      </a>
    </li>

    <li>
      <a href="../modules/teacher.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-person-badge me-2"></i>Giáo viên
      </a>
    </li>

    <li>
      <a href="../modules/student.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-person-lines-fill me-2"></i>Học viên
      </a>
    </li>

    <li>
      <a href="../modules/course.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-journal-text me-2"></i>Khóa học
      </a>
    </li>

    <li>
      <a href="../modules/class.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-building me-2"></i>Lớp học
      </a>
    </li>

    <li>
      <a href="../modules/schedule.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-calendar-event me-2"></i>Lịch học
      </a>
    </li>

    <li>
      <a href="../views/admin_approve_enrollments.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-check-all me-2"></i>Duyệt đăng ký
      </a>
    </li>

    <li>
      <a href="../views/admin_certificate.php" class="d-block py-2 px-3 text-white">
        <i class="bi bi-award me-2"></i>Chứng chỉ
      </a>
    </li>
  </ul>
</nav>
