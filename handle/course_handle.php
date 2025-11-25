<?php
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/auth.php';

$conn = getDbConnection();
checkAdminAuth();

// Handle delete via query param (?delete=course_id)
if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);

    // Perform safe delete inside a transaction: remove dependent rows first
    $conn->begin_transaction();
    try {
        // Get classes for this course
        $clsStmt = $conn->prepare("SELECT class_id FROM classes WHERE course_id = ?");
        $clsStmt->bind_param('i', $delId);
        $clsStmt->execute();
        $clsRes = $clsStmt->get_result();

        if ($clsRes) {
            while ($row = $clsRes->fetch_assoc()) {
                $classId = intval($row['class_id']);

                // Delete schedules for class
                $delSched = $conn->prepare("DELETE FROM schedules WHERE class_id = ?");
                $delSched->bind_param('i', $classId);
                $delSched->execute();
                $delSched->close();

                // Delete enrollments for class
                $delEnroll = $conn->prepare("DELETE FROM enrollments WHERE class_id = ?");
                $delEnroll->bind_param('i', $classId);
                $delEnroll->execute();
                $delEnroll->close();
            }
        }
        $clsStmt->close();

        // Delete classes for the course
        $delClasses = $conn->prepare("DELETE FROM classes WHERE course_id = ?");
        $delClasses->bind_param('i', $delId);
        $delClasses->execute();
        $delClasses->close();

        // Finally delete the course
        $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
        $stmt->bind_param("i", $delId);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        header("Location: ../modules/course.php");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        error_log('Course delete failed for id ' . $delId . ': ' . $e->getMessage());
        // Show friendly message
        die('Không thể xóa khóa học do tồn tại dữ liệu liên quan (lớp, lịch, hoặc đăng ký). Vui lòng xóa các lớp/đăng ký liên quan trước.');
    }
}

// Handle save from POST (add/update) - dynamic to match actual DB columns
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = intval($_POST['course_id'] ?? 0);

    // Discover columns in `courses` table
    $colRes = $conn->query("SHOW COLUMNS FROM courses");
    $dbCols = [];
    if ($colRes) {
        while ($cr = $colRes->fetch_assoc()) {
            $dbCols[] = $cr['Field'];
        }
    }

    // Define possible fields we accept from the form and their types
    $possible = [
        'course_name' => 's',
        'duration' => 'i',
        'description' => 's',
        'status' => 's'
    ];

    // Build data array only for fields that exist in DB
    $data = [];
    foreach ($possible as $field => $type) {
        if (in_array($field, $dbCols, true) && isset($_POST[$field])) {
            $val = $_POST[$field];
            if ($type === 'i') $val = intval($val);
            else $val = trim($val);
            $data[$field] = $val;
        }
    }

    if (empty($data)) {
        // Nothing to save, redirect back
        header("Location: ../modules/course.php");
        exit;
    }

    if ($id > 0) {
        // UPDATE: build SET parts
        $sets = [];
        foreach (array_keys($data) as $f) $sets[] = "$f = ?";
        $sql = "UPDATE courses SET " . implode(', ', $sets) . " WHERE course_id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            // bind types and params
            $types = '';
            $params = [];
            foreach ($data as $k => $v) {
                $types .= ($possible[$k] ?? 's');
                $params[] = $v;
            }
            $types .= 'i'; // course_id
            $params[] = $id;

            $bind_names[] = $types;
            for ($i = 0; $i < count($params); $i++) {
                $bind_names[] = &$params[$i];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind_names);
            $stmt->execute();
        }
    } else {
        // INSERT
        $fields = array_keys($data);
        $placeholders = implode(',', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO courses (" . implode(',', $fields) . ") VALUES (" . $placeholders . ")";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $types = '';
            $params = [];
            foreach ($data as $k => $v) {
                $types .= ($possible[$k] ?? 's');
                $params[] = $v;
            }

            $bind_names = [];
            $bind_names[] = $types;
            for ($i = 0; $i < count($params); $i++) {
                $bind_names[] = &$params[$i];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind_names);
            $stmt->execute();
        }
    }

    header("Location: ../modules/course.php");
    exit;
}

// If neither delete nor save was triggered, redirect to course listing
header("Location: ../modules/course.php");
exit;
?>

