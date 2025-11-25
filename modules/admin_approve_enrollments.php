<?php
// modules/admin_approve_enrollments.php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

// Kiểm tra admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../views/home.php");
    exit;
}

try {
    $conn = getDbConnection();

    // Lấy danh sách đăng ký chờ duyệt (status = 'pending' hoặc NULL)
    // NOTE: không chọn các cột start_date/end_date để tránh lỗi nếu cột không tồn tại
    $query = "
        SELECT 
            e.enrollment_id,
            e.student_id,
            e.class_id,
                e.status,
                s.student_name,
                u.email AS student_email,
            c.class_name,
            co.course_name,
            t.teacher_name
            FROM enrollments e
            JOIN students s ON e.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
        JOIN classes c ON e.class_id = c.class_id
        JOIN courses co ON c.course_id = co.course_id
        JOIN teachers t ON c.teacher_id = t.teacher_id
        WHERE e.status IS NULL OR e.status = 'pending'
        ORDER BY e.enrollment_id DESC
    ";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        // Ghi log chi tiết để debug
        error_log("admin_approve_enrollments: prepare failed: " . $conn->error);
        throw new Exception("Lỗi chuẩn bị truy vấn (xem logs)");
    }

    if (!$stmt->execute()) {
        error_log("admin_approve_enrollments: execute failed: " . $stmt->error);
        throw new Exception("Lỗi khi thực thi truy vấn (xem logs)");
    }

    $result = $stmt->get_result();
    if ($result === false) {
        error_log("admin_approve_enrollments: get_result failed: " . $stmt->error);
        throw new Exception("Lỗi khi lấy kết quả truy vấn (xem logs)");
    }
    $pending_enrollments = [];
    
    while ($row = $result->fetch_assoc()) {
        // Nếu cần hiển thị ngày bắt đầu/kết thúc nhưng bảng không có cột,
        // có thể truy vấn thêm sau này. Hiện tại gán mặc định trống.
        if (!isset($row['start_date'])) $row['start_date'] = '';
        if (!isset($row['end_date'])) $row['end_date'] = '';
        $pending_enrollments[] = $row;
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // Log full exception and also show message on page for local debug
    error_log("Error in admin_approve_enrollments.php: " . $e->getMessage());
    // Show the specific error message to help debugging on local environment
    $_SESSION['error_msg'] = "Lỗi khi tải danh sách đăng ký: " . htmlspecialchars($e->getMessage());
    $pending_enrollments = [];
}
?>
