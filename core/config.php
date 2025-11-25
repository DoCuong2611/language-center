<?php
// core/config.php
// Định nghĩa đường dẫn gốc và BASE_URL (chỉnh BASE_URL nếu project không nằm ở /language-center)
define('ROOT_PATH', dirname(__DIR__));
if (!defined('BASE_URL')) {
    // Nếu bạn deploy vào subfolder khác, sửa '/language-center' cho đúng
    define('BASE_URL', '/language-center');
}

// Helpers
function require_core($file) {
    $path = ROOT_PATH . '/core/' . ltrim($file, '/');
    require_once $path;
}
function include_view($file) {
    $path = ROOT_PATH . '/' . ltrim($file, '/');
    include $path;
}
function redirect_to($path) {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
