<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN - SUKATANI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: url('sawah.jpg') no-repeat center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            top: 0;
            left: 0;
        }
        .login-card {
            position: relative;
            z-index: 2;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9);
            width: 100%;
            max-width: 400px;
        }
        .title { font-weight: bold; color: #198754; }
        .btn-success, .form-control { border-radius: 10px; }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12 d-flex justify-content-center">
            <div class="card shadow p-4 login-card">
                <h3 class="text-center mb-2 title">🌾 SUKATANI</h3>
                <p class="text-center text-muted mb-4">Sistem Peminjaman Alat Pertanian</p>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger text-center small"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success text-center small"><?= htmlspecialchars($_GET['success']); ?></div>
                <?php endif; ?>

                <form method="POST" action="proseslogin.php">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <button type="submit" class="btn btn-success w-100 mb-3">Login</button>
                </form>

                <div class="text-center">
                    <p class="text-muted">Belum punya akun?
                        <a href="register.php" class="text-success fw-bold text-decoration-none">Daftar di sini</a>
                    </p>
                </div>

                <hr>
                <p class="text-center small text-muted mb-0">🌱 Bertani Lebih Mudah & Modern</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>