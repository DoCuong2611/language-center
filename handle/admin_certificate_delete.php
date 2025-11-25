<?php
require_once '../core/check_admin.php';
require_once '../core/db_connect.php';
$conn = getDbConnection();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM certificates WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../views/admin_certificate.php?success=Đã xóa chứng chỉ thành công!");
        exit;
    } else {
        header("Location: ../views/admin_certificate.php?error=Không thể xóa chứng chỉ!");
        exit;
    }
} else {
    header("Location: ../views/admin_certificate.php?error=Thiếu ID chứng chỉ!");
    exit;
}
