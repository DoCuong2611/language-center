<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Trung tâm Ngoại ngữ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-card {
            max-width: 450px;
            margin: 40px auto;
            border-radius: 16px;
        }
        .register-card .card-body {
            padding: 2rem;
        }
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
        }
        .logo-container img {
            width: 90px;
            height: auto;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #198754;
            border: none;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #157347;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg border-0 register-card">
        <div class="card-body">
            <!-- 🏫 Tiêu đề trung tâm -->
            <h3 class="text-center mb-2 fw-bold text-uppercase">Trung Tâm Ngoại Ngữ Tiếng Anh FIT Center</h3>
            <h6 class="text-center text-muted mb-4">Đăng ký tài khoản mới</h6>

            <!-- 🖼️ Logo căn giữa -->
            <div class="logo-container">
                <img src="../assets/images/logo.png" alt="Logo Trung tâm">
            </div>

            <!-- Form đăng ký -->
            <form action="../handle/register_handle.php" method="POST">
                <!-- Họ và tên -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nguyễn Văn A" required>
                </div>

                <!-- Tên đăng nhập -->
                <div class="mb-3">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Tên đăng nhập" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                </div>

                <!-- Mật khẩu -->
                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <!-- Nhập lại mật khẩu -->
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Nhập lại mật khẩu</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Đăng ký</button>
            </form>

            <!-- Thông báo lỗi -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger mt-3"><?= htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <p class="text-center mt-3 mb-0">
                Đã có tài khoản? <a href="home.php">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
