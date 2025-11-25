<?php
require_once __DIR__ . '/../core/config.php';
$baseURL = BASE_URL;
?>

<nav class="sidebar bg-white shadow-sm p-3" style="width: 250px; min-height: 100vh;">
    <div class="text-center mb-3">
        <i class="bi bi-person-circle display-5 text-primary"></i>
        <h5 class="mt-2">Học viên</h5>
        <hr>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="<?= $baseURL ?>/views/student_courses.php" class="nav-link d-flex align-items-center text-dark">
                <i class="bi bi-book me-2"></i> Khóa học của tôi
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $baseURL ?>/views/student_scores.php" class="nav-link d-flex align-items-center text-dark">
                <i class="bi bi-bar-chart-line me-2"></i> Kết quả học tập
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $baseURL ?>/views/student_schedule.php" class="nav-link d-flex align-items-center text-dark">
                <i class="bi bi-calendar-event me-2"></i> Lịch học
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $baseURL ?>/views/student_register_course.php" class="nav-link d-flex align-items-center text-dark">
                <i class="bi bi-calendar-event me-2"></i> Đăng kí khóa học
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $baseURL ?>/views/student_profile.php" class="nav-link d-flex align-items-center text-dark">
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
