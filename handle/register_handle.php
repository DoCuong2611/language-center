<?php
require_once("../core/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Kiểm tra các trường không được để trống
    if (empty($fullname) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: ../views/register.php?error=Vui lòng điền đầy đủ thông tin!");
        exit();
    }

    // Kiểm tra mật khẩu trùng khớp
    if ($password !== $confirm_password) {
        header("Location: ../views/register.php?error=Mật khẩu nhập lại không khớp!");
        exit();
    }

    // Kiểm tra độ dài mật khẩu
    if (strlen($password) < 6) {
        header("Location: ../views/register.php?error=Mật khẩu phải có ít nhất 6 ký tự!");
        exit();
    }

    // Kết nối và kiểm tra xem tên đăng nhập hoặc email đã tồn tại chưa
    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: ../views/register.php?error=Tên đăng nhập hoặc email đã tồn tại!");
        $stmt->close();
        $conn->close();
        exit();
    }

    $stmt->close();

    // Không mã hóa (để dễ test)
    $hashedPassword = $password;

    // Mặc định role = "student"
    $role = "student";

    // Thêm tài khoản mới vào database (cùng với fullname)
    $stmt = $conn->prepare("INSERT INTO users (fullname, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $username, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        // Lấy ID user vừa tạo
        $userId = $conn->insert_id;

        // Nếu role là student thì thêm vào bảng students (email lưu ở bảng users)
        // Some DB schemas require phone/address NOT NULL — insert with empty defaults
        $sql = "INSERT INTO students (user_id, student_name, phone, address) VALUES (?, ?, '', '')";
        $stmt_student = $conn->prepare($sql);
        if (!$stmt_student) {
            error_log('register_handle.php prepare students failed: ' . $conn->error);
        } else {
            $stmt_student->bind_param("is", $userId, $fullname);
            $stmt_student->execute();
            $stmt_student->close();
        }

        header("Location: ../views/home.php?success=Đăng ký thành công! Bạn có thể đăng nhập ngay.");
    } else {
        header("Location: ../views/register.php?error=Đăng ký thất bại, vui lòng thử lại!");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../views/register.php");
    exit();
}
?>
