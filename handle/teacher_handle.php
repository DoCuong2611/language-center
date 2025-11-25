<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
checkAdminAuth();

$conn = getDbConnection();

// Lấy action
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    /* ===============================
       🟢 1. THÊM GIÁO VIÊN
    ================================ */
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id      = (int)($_POST['user_id'] ?? 0);
            $teacher_name = trim($_POST['teacher_name'] ?? '');
            $phone        = trim($_POST['phone'] ?? '');
            $address      = trim($_POST['address'] ?? '');
            $nationality  = trim($_POST['nationality'] ?? 'Việt Nam');
            $salary       = (float)($_POST['salary'] ?? 0);
            $qualification= trim($_POST['qualification'] ?? '');

            if (!$user_id || $teacher_name === '' || $qualification === '') {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Vui lòng nhập đầy đủ thông tin!"));
                exit;
            }

            // Kiểm tra trùng user_id
            $check = $conn->prepare("SELECT 1 FROM teachers WHERE user_id = ?");
            $check->bind_param("i", $user_id);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Tài khoản này đã có thông tin giáo viên!"));
                exit;
            }

            // Thêm mới
            $stmt = $conn->prepare("
                INSERT INTO teachers (user_id, teacher_name, phone, address, nationality, salary, qualification)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            if (!$stmt) {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Lỗi SQL: " . $conn->error));
                exit;
            }

            $stmt->bind_param("issssds", $user_id, $teacher_name, $phone, $address, $nationality, $salary, $qualification);

            if ($stmt->execute()) {
                header("Location: /language-center/modules/teacher.php?success=1");
            } else {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Không thể thêm giáo viên: " . $stmt->error));
            }
            $stmt->close();
            exit;
        }
        break;


    /* ===============================
       🟡 2. CẬP NHẬT GIÁO VIÊN
    ================================ */
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id           = (int)($_POST['teacher_id'] ?? 0);
            $teacher_name = trim($_POST['teacher_name'] ?? '');
            $phone        = trim($_POST['phone'] ?? '');
            $address      = trim($_POST['address'] ?? '');
            $nationality  = trim($_POST['nationality'] ?? 'Việt Nam');
            $salary       = (float)($_POST['salary'] ?? 0);
            $qualification= trim($_POST['qualification'] ?? '');

            if ($id <= 0 || $teacher_name === '' || $qualification === '') {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Thiếu thông tin cần thiết!"));
                exit;
            }

            $stmt = $conn->prepare("
                UPDATE teachers
                SET teacher_name=?, phone=?, address=?, nationality=?, salary=?, qualification=?
                WHERE teacher_id=?
            ");
            if (!$stmt) {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Lỗi SQL: " . $conn->error));
                exit;
            }

            $stmt->bind_param("ssssdis", $teacher_name, $phone, $address, $nationality, $salary, $qualification, $id);

            if ($stmt->execute()) {
                header("Location: /language-center/modules/teacher.php?updated=1");
            } else {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Không thể cập nhật: " . $stmt->error));
            }
            $stmt->close();
            exit;
        }
        break;


    /* ===============================
       🔴 3. XÓA GIÁO VIÊN
    ================================ */
    case 'delete':
        $id = 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['teacher_id'] ?? 0);
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $id = (int)($_GET['id'] ?? 0);
        }

        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM teachers WHERE teacher_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                header("Location: /language-center/modules/teacher.php?deleted=1");
            } else {
                header("Location: /language-center/modules/teacher.php?error=" . urlencode("Không thể xóa giáo viên: " . $stmt->error));
            }
            $stmt->close();
            exit;
        } else {
            header("Location: /language-center/modules/teacher.php?error=" . urlencode("Không xác định được giáo viên cần xóa!"));
            exit;
        }
        break;


    /* ===============================
       ⚪ 4. MẶC ĐỊNH
    ================================ */
    default:
        header("Location: /language-center/modules/teacher.php");
        exit;
}
?>
