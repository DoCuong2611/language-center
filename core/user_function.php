<?php
require_once("db_connect.php");

/**
 * Lấy thông tin người dùng theo ID
 */
function getUserById($id)
{
    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT user_id, username, fullname, email, role FROM users WHERE user_id = ?");
    if (!$stmt) return false;
    
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

/**
 * Thêm người dùng mới
 * @return int|false  ID của user vừa thêm, hoặc false nếu thất bại
 */
function addUser($username, $password, $fullname, $email, $role, &$err = null)
{
    $conn = getDbConnection();

    // Validate cơ bản
    if (empty($username) || empty($password) || empty($email) || empty($role)) {
        $err = "Thiếu thông tin bắt buộc.";
        return false;
    }

    // Kiểm tra trùng username/email
    $check = $conn->prepare("SELECT 1 FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $err = "Tên đăng nhập hoặc email đã tồn tại.";
        $check->close();
        return false;
    }
    $check->close();

    // Không mã hóa mật khẩu (lưu nguyên bản)
    $hashed = $password;

    // Thêm người dùng
    $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, role) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        $err = "Lỗi SQL: " . $conn->error;
        return false;
    }

    $stmt->bind_param("sssss", $username, $hashed, $fullname, $email, $role);
    if (!$stmt->execute()) {
        $err = "Không thể thêm người dùng: " . $stmt->error;
        $stmt->close();
        return false;
    }

    $insert_id = $stmt->insert_id;
    $stmt->close();

    return $insert_id; // ✅ Trả về ID user vừa tạo
}

/**
 * Cập nhật người dùng
 */
function updateUser($id, $username, $fullname, $email, $role)
{
    $conn = getDbConnection();

    // Kiểm tra trùng username/email của user khác
    $check = $conn->prepare("SELECT 1 FROM users WHERE (username = ? OR email = ?) AND user_id != ?");
    $check->bind_param("ssi", $username, $email, $id);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        return false;
    }
    $check->close();

    $stmt = $conn->prepare("UPDATE users SET username=?, fullname=?, email=?, role=? WHERE user_id=?");
    if (!$stmt) return false;

    $stmt->bind_param("ssssi", $username, $fullname, $email, $role, $id);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

/**
 * Xóa người dùng
 */
function deleteUser($id)
{
    $conn = getDbConnection();
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    if (!$stmt) return false;
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
?>
