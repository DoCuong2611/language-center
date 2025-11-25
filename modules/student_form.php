<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();
$conn = getDbConnection();

// --- Lấy ID học viên ---
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    // Không có ID thì quay lại danh sách
    header("Location: student.php");
    exit;
}

// --- Truy vấn thông tin học viên ---
$sql = "
SELECT 
    s.student_id,
    s.student_name,
    s.phone,
    u.user_id,
    u.username,
    u.email
FROM students s
JOIN users u ON s.user_id = u.user_id
WHERE s.student_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    // Thử tìm theo user_id nếu student_id không có
    $sql2 = "
    SELECT 
        s.student_id,
        s.student_name,
        s.phone,
        u.user_id,
        u.username,
        u.email
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    WHERE u.user_id = ? OR s.student_id = ?
    ";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ii", $id, $id);
    $stmt2->execute();
    $student = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();
    
    if (!$student) {
        header("Location: student.php?error=Không+tìm+thấy+học+viên");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thông tin học viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/header.css">
  <link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>
  <?php include("../includes/header.php"); ?>
  <div class="d-flex">
    <?php include("../includes/sidebar_admin.php"); ?>
    <div class="container-fluid p-4">
      
      <h4 class="text-primary mb-4">
        <i class="bi bi-person-lines-fill"></i> Sửa thông tin học viên
      </h4>

      <form action="../handle/student_handle.php?action=update" method="POST" class="row g-3">
        <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">

        <!-- Họ tên -->
        <div class="col-md-6">
          <label class="form-label">Họ tên học viên <span class="text-danger">*</span></label>
          <input type="text" name="student_name" class="form-control" 
                 value="<?= htmlspecialchars($student['student_name']) ?>" required>
        </div>

        <!-- Số điện thoại -->
        <div class="col-md-6">
          <label class="form-label">Số điện thoại</label>
          <input type="text" name="phone" class="form-control" 
                 value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
        </div>

        <!-- Username -->
        <div class="col-md-6">
          <label class="form-label">Tài khoản (Username)</label>
          <input type="text" class="form-control" 
                 value="<?= htmlspecialchars($student['username']) ?>" readonly>
        </div>

        <!-- Email -->
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" 
                 value="<?= htmlspecialchars($student['email']) ?>" readonly>
        </div>

        <div class="col-12 mt-3">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Lưu thay đổi
          </button>
          <a href="student.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
          </a>
        </div>
      </form>

    </div>
  </div>
</body>
</html>
