<?php
require_once("../core/db_connect.php");
require_once("../core/auth.php");
require_once("../core/user_function.php");
checkAdminAuth();

$conn = getDbConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    /* ======================================================
       🟢 THÊM NGƯỜI DÙNG MỚI
    ====================================================== */
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $fullname = trim($_POST['fullname'] ?? '');
            $email    = trim($_POST['email']);
            $password = $_POST['password'];
            $role     = $_POST['role'];

            $err = null;
            $new_user_id = addUser($username, $password, $fullname, $email, $role, $err);

            if ($new_user_id) {
                /* --------------------------
                   🧩 Tự động thêm hồ sơ phụ
                --------------------------- */
                if ($role === 'teacher') {
                    $stmt = $conn->prepare("
                        INSERT INTO teachers (user_id, teacher_name, phone, address, nationality, salary, qualification)
                        VALUES (?, ?, '', '', 'Việt Nam', 10000000, 'Chưa cập nhật')
                    ");
                    if ($stmt) {
                        $stmt->bind_param("is", $new_user_id, $fullname);
                        $stmt->execute();
                        $stmt->close();
                    }
                } elseif ($role === 'student') {
                    // Ensure required NOT NULL columns are provided (phone/address)
                    $sql = "INSERT INTO students (user_id, student_name, phone, address) VALUES (?, ?, '', '')";
                    $stmt = $conn->prepare($sql);
                    if (!$stmt) {
                        error_log('user_handle.php prepare students failed: ' . $conn->error);
                    } else {
                        $stmt->bind_param("is", $new_user_id, $fullname);
                        $stmt->execute();
                        $stmt->close();
                    }

                }

                header("Location: ../modules/user_management.php?success=1");
            } else {
                $msg = $err ? urlencode($err) : urlencode('Thất+bại');
                header("Location: ../modules/user_management.php?error={$msg}");
            }
            exit;
        }
        break;


    /* ======================================================
       🟡 CẬP NHẬT NGƯỜI DÙNG
    ====================================================== */
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id       = (int)$_POST['user_id'];
            $username = trim($_POST['username']);
            $fullname = trim($_POST['fullname'] ?? '');
            $email    = trim($_POST['email']);
            $role     = $_POST['role'];

            $success = updateUser($id, $username, $fullname, $email, $role);

            if ($success) {
                // Đồng bộ hồ sơ phụ
                $hasTeacher = $conn->query("SELECT 1 FROM teachers WHERE user_id = $id")->num_rows > 0;
                $hasStudent = $conn->query("SELECT 1 FROM students WHERE user_id = $id")->num_rows > 0;

                if ($role === 'teacher' && !$hasTeacher) {
                    $conn->query("
                        INSERT INTO teachers (user_id, teacher_name, phone, address, nationality, salary, qualification)
                        VALUES ($id, '{$conn->real_escape_string($fullname)}', '', '', 'Việt Nam', 0, 'Chưa cập nhật')
                    ");
                } elseif ($role === 'student' && !$hasStudent) {
                    // Insert minimal required student profile columns. Avoid using non-existent 'join_date' or 'status' columns.
                    $escapedName = $conn->real_escape_string($fullname);
                    $conn->query("INSERT INTO students (user_id, student_name, phone, address) VALUES ($id, '$escapedName', '', '')");
                } elseif ($role === 'admin') {
                    $conn->query("DELETE FROM teachers WHERE user_id = $id");
                    $conn->query("DELETE FROM students WHERE user_id = $id");
                }

                header("Location: ../modules/user_management.php?updated=1");
            } else {
                header("Location: ../modules/user_management.php?error=Thất+bại");
            }
            exit;
        }
        break;


    /* ======================================================
       🔴 XÓA NGƯỜI DÙNG
    ====================================================== */
    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['user_id'] ?? 0);
            if ($id <= 0) {
                header("Location: ../modules/user_management.php?error=" . urlencode('ID không hợp lệ'));
                exit;
            }

            // Xóa dữ liệu phụ trước
            $conn->query("DELETE FROM teachers WHERE user_id = $id");
            $conn->query("DELETE FROM students WHERE user_id = $id");

            $success = deleteUser($id);
            if ($success) {
                header("Location: ../modules/user_management.php?deleted=1");
            } else {
                header("Location: ../modules/user_management.php?error=" . urlencode('Xóa thất bại'));
            }
            exit;
        }
        break;


    /* ======================================================
       ⚪ MẶC ĐỊNH
    ====================================================== */
    default:
        header("Location: ../modules/user_management.php");
        exit;
}
?>
