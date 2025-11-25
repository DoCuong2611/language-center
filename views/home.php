<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trung tâm Ngoại ngữ - Đăng nhập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url('../assets/images/background.png') center/cover fixed;
      color: #fff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main {
      flex: 1 0 auto;
      padding: 2rem 0;
    }
    .card {
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff;
    }
    input.form-control {
      background-color: rgba(255, 255, 255, 0.8);
    }
    
    .logo {
      width: 80px; /* Kích thước cố định cho logo */
      height: 80px; /* Giữ tỷ lệ vuông */
      object-fit: contain; /* Đảm bảo logo không bị méo */
      margin-bottom: 1rem;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <main class="flex-fill d-flex align-items-center justify-content-center">
    <div class="container">
      <div class="row align-items-center justify-content-center">
        <!-- Giới thiệu -->
        <div class="col-lg-6 text-center mb-4 mb-lg-0">
          <img src="../assets/images/logo.png" alt="Logo Trung tâm Ngoại ngữ" class="logo mb-3">
          <h1 class="fw-bold">Trung Tâm Ngoại Ngữ Tiếng Anh FIT Center</h1>
          <p class="lead">Nâng cao kỹ năng, chinh phục tương lai với các khóa học tiếng Anh chất lượng cao!</p>
        </div>

        <!-- Form đăng nhập -->
        <div class="col-lg-4">
          <div class="card border-0 shadow-lg p-4 rounded-4">
            <h4 class="text-center mb-3 fw-bold">Đăng nhập</h4>

            <form action="../handle/login_handle.php" method="POST">
              <div class="mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
              </div>

              <div class="d-grid mb-3">
                <button type="submit" class="btn btn-light text-primary fw-semibold">Đăng nhập</button>
              </div>

              <div class="text-center">
                <p class="mb-0 text-white-50">Chưa có tài khoản? 
                  <a href="register.php" class="text-warning text-decoration-none fw-semibold">Đăng ký ngay</a>
                </p>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <?php include("../includes/footer.php"); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
