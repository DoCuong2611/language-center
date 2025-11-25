<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền teacher
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'teacher') {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$user = $_SESSION['user'] ?? null;
$user_id = $user['user_id'] ?? $user['id'] ?? null;

$conn = getDbConnection();

/* Lấy thông tin giáo viên */
$sqlTeacher = "
    SELECT t.*, u.email, u.fullname, u.username
    FROM teachers t
    JOIN users u ON t.user_id = u.user_id
    WHERE t.user_id = ?
";
$stmtTeacher = $conn->prepare($sqlTeacher);
$stmtTeacher->bind_param("i", $user_id);
$stmtTeacher->execute();
$teacher = $stmtTeacher->get_result()->fetch_assoc();
$stmtTeacher->close();

if (!$teacher) {
    header('Location: ' . BASE_URL . '/views/home.php');
    exit;
}

$teacher_id = $teacher['teacher_id'];

$message = '';
$error = '';

// Xử lý form cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $teacher_name = trim($_POST['teacher_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nationality = trim($_POST['nationality'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');

    // Validation
    if (empty($teacher_name)) {
        $error = "Vui lòng nhập họ tên.";
    } elseif (empty($nationality)) {
        $error = "Vui lòng nhập quốc tịch.";
    } elseif (empty($qualification)) {
        $error = "Vui lòng nhập trình độ chuyên môn.";
    }

    if (!$error) {
        // Cập nhật thông tin
        $sqlUpdate = "
            UPDATE teachers 
            SET teacher_name = ?, phone = ?, nationality = ?, qualification = ?
            WHERE teacher_id = ?
        ";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("ssssi", $teacher_name, $phone, $nationality, $qualification, $teacher_id);
        
        if ($stmtUpdate->execute()) {
            $message = "Cập nhật hồ sơ thành công! Thông tin đã được lưu.";
            // Cập nhật lại dữ liệu
            $teacher['teacher_name'] = $teacher_name;
            $teacher['phone'] = $phone;
            $teacher['nationality'] = $nationality;
            $teacher['qualification'] = $qualification;
        } else {
            $error = "Có lỗi khi cập nhật. Vui lòng thử lại.";
        }
        $stmtUpdate->close();
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ cá nhân - Giáo viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/dashboard.css">
</head>

<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_teacher.php'; ?>

    <main class="main-content">
        <div class="container">

            <h2 class="mb-4">
                <i class="bi bi-person-circle"></i> Hồ sơ cá nhân
            </h2>

            <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Thông tin cá nhân</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="update">

                                <!-- Tên đăng nhập (không chỉnh sửa) -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tên đăng nhập</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($teacher['username']) ?>" readonly>
                                    <small class="text-muted">Không thể thay đổi tên đăng nhập</small>
                                </div>

                                <!-- Email (không chỉnh sửa) -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($teacher['email']) ?>" readonly>
                                    <small class="text-muted">Liên hệ admin để thay đổi email</small>
                                </div>

                                <!-- Họ tên (chỉnh sửa) -->
                                <div class="mb-3">
                                    <label for="teacher_name" class="form-label fw-bold">Họ tên</label>
                                    <input type="text" id="teacher_name" name="teacher_name" class="form-control" 
                                           value="<?= htmlspecialchars($teacher['teacher_name']) ?>" required>
                                </div>

                                <!-- Số điện thoại (chỉnh sửa) -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Số điện thoại</label>
                                    <input type="text" id="phone" name="phone" class="form-control" 
                                           value="<?= htmlspecialchars($teacher['phone'] ?? '') ?>" 
                                           placeholder="VD: 0912345678">
                                </div>

                                <!-- Quốc tịch (chỉnh sửa) -->
                                <div class="mb-3">
                                    <label for="nationality" class="form-label fw-bold">Quốc tịch <span class="text-danger">*</span></label>
                                    <input type="text" id="nationality" name="nationality" class="form-control" 
                                           value="<?= htmlspecialchars($teacher['nationality'] ?? '') ?>" 
                                           placeholder="VD: Việt Nam" required>
                                </div>

                                <!-- Trình độ chuyên môn (chỉnh sửa) -->
                                <div class="mb-3">
                                    <label for="qualification" class="form-label fw-bold">Trình độ chuyên môn <span class="text-danger">*</span></label>
                                    <textarea id="qualification" name="qualification" class="form-control" rows="3" 
                                              placeholder="VD: Thạc sĩ TESOL, Cử nhân Ngữ văn Anh, Chứng chỉ TOEFL ITP..." required><?= htmlspecialchars($teacher['qualification'] ?? '') ?></textarea>
                                    <small class="text-muted">Nhập chi tiết trình độ và các chứng chỉ của bạn</small>
                                </div>

                                <!-- Nút thao tác -->
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Lưu thay đổi
                                    </button>
                                    <a href="<?= BASE_URL ?>/modules/teacher_dashboard.php" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Quay lại
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm bg-light">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Thông tin thêm</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Lương:</strong></p>
                            <p class="text-success fs-5"><?= number_format($teacher['salary'] ?? 0, 0, ',', '.') ?> đ</p>

                            <hr>

                            <p class="small text-muted mb-0">
                                <i class="bi bi-exclamation-circle"></i> Để thay đổi lương hoặc xóa tài khoản, vui lòng liên hệ với quản trị viên.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
