<?php
require_once(__DIR__ . '/../core/db_connect.php');
$conn = getDbConnection();

// 1️⃣ Lấy thống kê tổng quan
$countUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'] ?? 0;
$countTeachers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='teacher'")->fetch_assoc()['total'] ?? 0;
$countStudents = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'")->fetch_assoc()['total'] ?? 0;
$countCourses = $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'] ?? 0;

// 2️⃣ Biểu đồ học viên theo tháng
$chartData = [];
$result = $conn->query("
    SELECT MONTH(co.start_date) AS month, COUNT(*) AS total
    FROM enrollments e
    JOIN classes cl ON e.class_id = cl.class_id
    JOIN courses co ON cl.course_id = co.course_id
    GROUP BY MONTH(co.start_date)
");
while ($row = $result->fetch_assoc()) {
    $chartData[(int)$row['month']] = $row['total'];
}
$months = range(1, 12);
$dataPoints = [];
foreach ($months as $m) {
    $dataPoints[$m] = $chartData[$m] ?? 0;
}
$maxValue = max($dataPoints) ?: 1;

// 3️⃣ Top 5 khóa học có nhiều học viên nhất
$topCourses = $conn->query("
    SELECT co.course_name AS course_name, COUNT(e.enrollment_id) AS total_students
    FROM enrollments e
    JOIN classes cl ON e.class_id = cl.class_id
    JOIN courses co ON cl.course_id = co.course_id
    GROUP BY co.course_id
    ORDER BY total_students DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Trả dữ liệu về
return [
    'countUsers' => $countUsers,
    'countTeachers' => $countTeachers,
    'countStudents' => $countStudents,
    'countCourses' => $countCourses,
    'dataPoints' => $dataPoints,
    'maxValue' => $maxValue,
    'topCourses' => $topCourses
];
