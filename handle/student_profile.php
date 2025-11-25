<?php
// handle/student_profile.php
require_once __DIR__ . '/../core/db_connect.php';
$conn = getDbConnection();
session_start();
// Nếu thiếu student_id thì thử lấy từ session user
if (!isset($_SESSION['student_id'])) {
    if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'student') {
        $user_id = $_SESSION['user']['id'] ?? $_SESSION['user']['user_id'] ?? null;
        if ($user_id) {
            $lookup = $conn->prepare("SELECT student_id FROM students WHERE user_id = ? LIMIT 1");
            if ($lookup) {
                $lookup->bind_param("i", $user_id);
                $lookup->execute();
                $res = $lookup->get_result();
                $r = $res->fetch_assoc();
                if ($r && isset($r['student_id'])) {
                    $_SESSION['student_id'] = $r['student_id'];
                }
                $lookup->close();
            }
        }
    }
}

if (!isset($_SESSION['student_id'])) {
    header("Location: ../views/home.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_SESSION['student_id'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Lấy user_id liên kết (nếu có) để cập nhật bảng users
    $user_id = null;
    $uStmt = $conn->prepare("SELECT user_id FROM students WHERE student_id = ? LIMIT 1");
    if ($uStmt) {
        $uStmt->bind_param("i", $student_id);
        $uStmt->execute();
        $uRes = $uStmt->get_result()->fetch_assoc();
        $user_id = $uRes['user_id'] ?? null;
        $uStmt->close();
    }

    // Cập nhật bảng users (fullname, email) nếu user_id tồn tại
    if ($user_id) {
        $upUsers = $conn->prepare("UPDATE users SET fullname = ?, email = ? WHERE user_id = ?");
        if ($upUsers) {
            $upUsers->bind_param("ssi", $fullname, $email, $user_id);
            $ok1 = $upUsers->execute();
            $upUsers->close();
        } else {
            $ok1 = false;
        }
    } else {
        $ok1 = true; // không có users liên kết, bỏ qua
    }

    // Cập nhật các cột tồn tại trong bảng students (phone, address)
    $studentCols = [];
    $params = [];
    $types = '';

    $colCheck = $conn->query("SHOW COLUMNS FROM students LIKE 'phone'");
    if ($colCheck && $colCheck->num_rows > 0) {
        $studentCols[] = 'phone = ?'; $types .= 's'; $params[] = $phone;
    }
    $colCheck = $conn->query("SHOW COLUMNS FROM students LIKE 'address'");
    if ($colCheck && $colCheck->num_rows > 0) {
        $studentCols[] = 'address = ?'; $types .= 's'; $params[] = $address;
    }

    $ok2 = true;
    if (!empty($studentCols)) {
        $sql = 'UPDATE students SET ' . implode(', ', $studentCols) . ' WHERE student_id = ?';
        $stmt2 = $conn->prepare($sql);
        if ($stmt2) {
            // bind params dynamically
            $types .= 'i';
            $params[] = $student_id;
            $bindNames = [];
            $bindNames[] = & $types;
            for ($i=0;$i<count($params);$i++) {
                $bindNames[] = & $params[$i];
            }
            call_user_func_array([$stmt2, 'bind_param'], $bindNames);
            $ok2 = $stmt2->execute();
            $stmt2->close();
        } else {
            $ok2 = false;
        }
    }

    if ($ok1 && $ok2) {
        $_SESSION['success_msg'] = "Cập nhật thông tin thành công!";
    } else {
        $_SESSION['error_msg'] = "Đã xảy ra lỗi khi cập nhật!";
    }

    $conn->close();

    header("Location: ../views/student_profile.php");
    exit;
}
