<?php
require_once __DIR__ . '/../core/config.php';
require_once ROOT_PATH . '/handle/student_scores_handle.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả học tập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_student.php'; ?>

    <main class="main-content">
        <div class="container">
            <h3 class="mb-4 text-primary"><i class="bi bi-bar-chart"></i> Kết quả học tập</h3>

            <?php if (empty($student_scores)): ?>
                <div class="alert alert-info">Bạn chưa có kết quả học tập nào.</div>

            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Tên học viên</th>
                            <th>Tên lớp</th>
                            <th>Khóa học</th>
                            <th>Giáo viên</th>
                            <th>Speaking</th>
                            <th>Listening</th>
                            <th>Reading</th>
                            <th>Writing</th>
                            <th>Overall</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($student_scores as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['student_name']) ?></td>
                            <td><?= htmlspecialchars($item['class_name']) ?></td>
                            <td><?= htmlspecialchars($item['course_name']) ?></td>
                            <td><?= htmlspecialchars($item['teacher_name']) ?></td>
                            <td><?= $item['speaking'] !== null ? $item['speaking'] : '-' ?></td>
                            <td><?= $item['listening'] !== null ? $item['listening'] : '-' ?></td>
                            <td><?= $item['reading'] !== null ? $item['reading'] : '-' ?></td>
                            <td><?= $item['writing'] !== null ? $item['writing'] : '-' ?></td>
                            <td class="fw-bold text-primary">
                                <?= $item['overall'] !== null ? $item['overall'] : '-' ?>
                            </td>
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
