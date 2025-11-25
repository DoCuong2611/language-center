<?php
require_once __DIR__ . '/../modules/student_schedule.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch học của tôi - FIT Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_student.php'; ?>

    <main class="main-content">
        <div class="container">
            <h2 class="mb-4">Lịch học của tôi</h2>

            <?php if (empty($schedules)): ?>
                    <div class="alert alert-info">Hiện bạn chưa có lịch học nào.</div>
            <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Ngày học</th>
                                    <th>Giờ bắt đầu</th>
                                    <th>Giờ kết thúc</th>
                                    <th>Phòng</th>
                                    <th>Lớp</th>
                                    <th>Khóa học</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedules as $s): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($s['schedule_date']) ?></td>
                                        <td><?= htmlspecialchars($s['start_time']) ?></td>
                                        <td><?= htmlspecialchars($s['end_time']) ?></td>
                                        <td><?= htmlspecialchars($s['room']) ?></td>
                                        <td><?= htmlspecialchars($s['class_name']) ?></td>
                                        <td><?= htmlspecialchars($s['course_name']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
