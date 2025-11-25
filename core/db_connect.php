<?php
function getDbConnection() {
    $servername = "localhost";
    $username = "root";
    $password = "Cuong@123";
    $dbname = "language_center";
    $port = 3306;

    // Kết nối MySQLi
    $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

    // Kiểm tra kết nối
    if (!$conn) {
        die("Kết nối database thất bại: " . mysqli_connect_error());
    }

    // Thiết lập mã hóa UTF-8 (để hiển thị tiếng Việt chính xác)
    mysqli_set_charset($conn, "utf8");

    return $conn;
}
?>
