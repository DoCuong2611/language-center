<?php
// Bảo đảm session hoạt động toàn hệ thống
session_set_cookie_params(0, '/');
session_start();

require_once(__DIR__ . '/../core/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Kiểm tra dữ liệu nhập
    if (empty($username) || empty($password)) {
        header("Location: ../views/home.php?error=Vui lòng nhập đầy đủ thông tin!");
        exit();
    }

    $conn = getDbConnection();

    // Tìm người dùng trong CSDL
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ⚠️ Nếu chưa mã hóa mật khẩu, dùng so sánh trực tiếp
        if ($password === $user['password']) {
            // Đăng nhập thành công
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'user_id' => $user['user_id'],
                // backward-compatible alias 'id' used in some handlers
                'id' => $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            // Nếu là student, cố gắng lấy student_id từ bảng students và lưu vào session
            if ($user['role'] === 'student') {
                $conn2 = getDbConnection();
                $lk = $conn2->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
                if ($lk) {
                    $lk->bind_param('i', $user['user_id']);
                    $lk->execute();
                    $res = $lk->get_result();
                    if ($res && $res->num_rows > 0) {
                        $r = $res->fetch_assoc();
                        $_SESSION['student_id'] = $r['student_id'];
                    }
                    $lk->close();
                }
                if ($conn2) $conn2->close();
            }

            // ✅ Chuyển hướng đúng dashboard theo role
            switch ($user['role']) {
                case 'admin':
                    header("Location: ../views/admin_content.php");
                    break;

                case 'teacher':
                    header("Location: ../modules/teacher_dashboard.php");
                    break;

                case 'student':
                    header("Location: ../views/student_courses.php");
                    break;

                default:
                    header("Location: ../views/home.php?error=Role không hợp lệ!");
                    break;
            }
            exit();
        } else {
            header("Location: ../views/home.php?error=Sai mật khẩu!");
            exit();
        }
    } else {
        header("Location: ../views/home.php?error=Tài khoản không tồn tại!");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../views/home.php");
    exit();
}
?>
