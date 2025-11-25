<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

$id = $_GET['id'] ?? null;
$editing = false;
$data = [
    'class_id' => '',
    'schedule_date' => '',
    'start_time' => '',
    'end_time' => '',
    'room' => ''
];

// Lấy danh sách lớp học (class_id, course_name, teacher_name)
 $classes = $conn->query("SELECT cl.class_id, cl.class_name, c.course_name, t.teacher_id,
                         COALESCE(t.teacher_name, u.fullname) AS teacher_name
                         FROM classes cl
                         JOIN courses c ON cl.course_id = c.course_id
                         LEFT JOIN teachers t ON cl.teacher_id = t.teacher_id
                         LEFT JOIN users u ON t.user_id = u.user_id
                         ORDER BY c.course_name ASC");

if (!$classes) {
    die("Lỗi query classes: " . $conn->error);
}

$class_count = $classes->num_rows;
$classes->data_seek(0); // Reset để dùng lại

// Lấy danh sách giáo viên để cho chọn (editable)
$teachers = $conn->query("SELECT t.teacher_id, COALESCE(t.teacher_name, u.fullname) AS teacher_name FROM teachers t LEFT JOIN users u ON t.user_id = u.user_id ORDER BY teacher_name ASC");
if (!$teachers) {
    // non-fatal: set empty result
    $teachers = [];
}

if ($id) {
    $editing = true;
    $stmt = $conn->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc() ?? [];
}

// Get today's date for validation
$today = date('Y-m-d');
$min_date = date('Y-m-d', strtotime('+1 day')); // Minimum date is tomorrow
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= $editing ? 'Sửa lịch học' : 'Thêm lịch học' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
  <?php include __DIR__ . '/../includes/header.php'; ?>
  <div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar_admin.php'; ?>
    <div class="container-fluid p-4">

<h2><?= $editing ? 'Sửa lịch học' : 'Thêm lịch học' ?></h2>

<?php if ($class_count == 0): ?>
    <div class="alert alert-warning">
        <strong>⚠️ Chưa có lớp học!</strong>
        <p>Vui lòng tạo lớp học trước khi thêm lịch học.</p>
        <a href="class_form.php" class="btn btn-primary">Tạo lớp học</a>
        <br><br>
        <small>Hoặc dùng <a href="../add_test_data.php">công cụ thêm dữ liệu test</a></small>
    </div>
<?php else: ?>

<form method="POST" action="../handle/schedule_handle.php">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3">
        <label class="form-label">Lớp học <span style="color:red">*</span></label>
        <select id="class_select" name="class_id" class="form-control" required>
            <option value="">-- Chọn lớp học --</option>
            <?php 
            $classes->data_seek(0);
            while ($c = $classes->fetch_assoc()): 
                $teacher_name = $c['teacher_name'] ?? '';
                // attempt to get teacher_id if present in resultset
                $teacher_id = $c['teacher_id'] ?? '';
            ?>
                <option value="<?= $c['class_id'] ?>" data-teacher-name="<?= htmlspecialchars($teacher_name) ?>" data-teacher-id="<?= htmlspecialchars($teacher_id) ?>" <?= $c['class_id'] == $data['class_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['course_name']) ?> - <?= htmlspecialchars($c['class_name']) ?> (<?= htmlspecialchars($teacher_name ?: 'Chưa gán') ?>)
                </option>
            <?php endwhile; ?>
        </select>
        <small class="form-text text-muted">Tổng: <?= $class_count ?> lớp</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Giáo viên</label>
        <select id="teacher_select" name="teacher_id" class="form-control">
            <option value="">-- Chọn giáo viên (có thể sửa) --</option>
            <?php if ($teachers && is_object($teachers)): ?>
                <?php $teachers->data_seek(0); while ($t = $teachers->fetch_assoc()): ?>
                    <option value="<?= $t['teacher_id'] ?>" <?= (isset($data['teacher_id']) && $data['teacher_id'] == $t['teacher_id']) ? 'selected' : '' ?>><?= htmlspecialchars($t['teacher_name']) ?></option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>
        <small class="form-text text-muted">Bạn có thể chọn giáo viên khác nếu muốn.</small>
    </div>

    <div class="mb-3">
        <label>Ngày học</label>
        <input type="date" name="schedule_date" class="form-control" required value="<?= htmlspecialchars($data['schedule_date'] ?? '') ?>" min="<?= $min_date ?>" title="Chỉ có thể chọn ngày từ hôm sau trở đi">
        <small class="form-text text-muted">Hôm nay là: <?= date('d/m/Y') ?></small>
    </div>

    <div class="mb-3">
        <label>Giờ bắt đầu</label>
        <input type="time" name="start_time" class="form-control" required value="<?= htmlspecialchars($data['start_time'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Giờ kết thúc</label>
        <input type="time" name="end_time" class="form-control" value="<?= htmlspecialchars($data['end_time'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>Phòng học</label>
        <input type="text" name="room" class="form-control" value="<?= htmlspecialchars($data['room'] ?? '') ?>">
    </div>

    <button class="btn btn-primary" name="save">Lưu</button>
    <a href="schedule.php" class="btn btn-secondary">Quay lại</a>
</form>

<?php endif; ?>

<script>
// Update teacher display when class changes
document.addEventListener('DOMContentLoaded', function(){
    var sel = document.getElementById('class_select');
    var disp = document.getElementById('teacher_name_display');
    var hid = document.getElementById('teacher_id_input');
    function update(){
        var opt = sel.options[sel.selectedIndex];
        var teacherId = '';
        if (opt && opt.dataset) teacherId = opt.dataset.teacherId || '';
        // set teacher_select value if teacherId available
        if (tsel) {
            // Ensure there's a persistent temporary option so the selected teacher always displays
            var tempId = 'opt_current_teacher';
            var tempOpt = document.getElementById(tempId);
            var teacherName = (opt && opt.dataset && opt.dataset.teacherName) ? opt.dataset.teacherName : '';
            if (!tempOpt) {
                tempOpt = document.createElement('option');
                tempOpt.id = tempId;
                tsel.insertBefore(tempOpt, tsel.firstChild.nextSibling); // after placeholder
            }
            tempOpt.value = teacherId || '';
            tempOpt.text = teacherName || (teacherId ? 'GV không rõ' : '-- Chọn giáo viên (có thể sửa) --');
            if (teacherId) {
                tsel.value = teacherId;
            } else {
                // if no teacher for class, set placeholder
                tsel.selectedIndex = 0;
            }
        }
    }
    sel.addEventListener('change', update);
    // initial
    update();
});
</script>

    </div>
  </div>
</body>
</html>
