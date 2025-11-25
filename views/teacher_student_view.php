<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Học viên lớp <?= htmlspecialchars($class_name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4 text-primary">
        <i class="bi bi-people"></i> Học viên lớp: <?= htmlspecialchars($class_name) ?>
    </h3>

    <a href="<?= BASE_URL ?>/modules/teacher_class.php" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Quay lại danh sách lớp
    </a>

    <table class="table table-bordered align-middle">
        <thead class="table-primary">
            <tr>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Email</th>
                <th>Speaking</th>
                <th>Listening</th>
                <th>Writing</th>
                <th>Overall</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($students_arr as $s): ?>
            <?php $editing = (isset($_GET['edit']) && $_GET['edit'] == $s['enrollment_id']); ?>

            <tr>
                <td><?= htmlspecialchars($s['student_name']) ?></td>
                <td><?= htmlspecialchars($s['phone']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>

                <?php if ($editing): ?>
                <form method="POST" action="<?= BASE_URL ?>/handle/teacher_save_grade.php">
                    <input type="hidden" name="enrollment_id" value="<?= $s['enrollment_id'] ?>">

                    <td><input class="form-control" type="number" step="0.01" name="speaking" value="<?= $s['speaking'] ?>"></td>
                    <td><input class="form-control" type="number" step="0.01" name="listening" value="<?= $s['listening'] ?>"></td>
                    <td><input class="form-control" type="number" step="0.01" name="writing" value="<?= $s['writing'] ?>"></td>
                    <td><input class="form-control" type="number" step="0.01" name="overall" value="<?= $s['overall'] ?>"></td>

                    <td>
                        <button class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Lưu</button>
                    </td>
                </form>

                <?php else: ?>
                    <td><?= $s['speaking'] ?? '-' ?></td>
                    <td><?= $s['listening'] ?? '-' ?></td>
                    <td><?= $s['writing'] ?? '-' ?></td>
                    <td><?= $s['overall'] ?? '-' ?></td>

                    <td>
                        <a class="btn btn-primary btn-sm"
                           href="?class_id=<?= $class_id ?>&edit=<?= $s['enrollment_id'] ?>">
                            <i class="bi bi-pencil-square"></i>
                            <?= ($s['speaking'] === null ? "Nhập điểm" : "Sửa điểm") ?>
                        </a>
                    </td>
                <?php endif; ?>

            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>

</body>
</html>
