<?php
// includes/header.php
require_once __DIR__ . '/../core/config.php';

// Ensure session started
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/');
    session_start();
}

$user = $_SESSION['user'] ?? null;
$username = $user['username'] ?? ($_SESSION['username'] ?? 'Khách');
?>
<style>
.main-header {
    padding: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.header-left {
    display: flex;
    align-items: center;
}
.header-left img.logo {
    max-height: 50px;
    width: auto;
}
.site-name {
    margin-left: 10px;
    font-size: 1.2em;
    font-weight: bold;
}
</style>
<div class="main-header">
  <div class="header-left">
    <a href="<?= BASE_URL ?>/views/dashboard.php">
      <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="FIT Center" class="logo">
    </a>
    <span class="site-name">FIT Center</span>
  </div>

  <div class="header-right">
    <div class="user-info-box">
      <i class="bi bi-person-circle user-icon"></i>
      <span class="username"><?= htmlspecialchars($username) ?></span>
      <a href="<?= BASE_URL ?>/handle/logout_handle.php" class="logout-link">
        <i class="bi bi-box-arrow-right logout-icon"></i>
      </a>
    </div>
  </div>
</div>
