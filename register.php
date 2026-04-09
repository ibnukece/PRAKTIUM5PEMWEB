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
    <title>REGISTRASI - SUKATANI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: url('sawah.jpg') no-repeat center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            top: 0;
            left: 0;
        }
        .register-card {
            position: relative;
            z-index: 2;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.9);
            width: 100%;
            max-width: 450px;
        }
        .title { font-weight: bold; color: #198754; }
        .btn-success, .form-control { border-radius: 10px; }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
    <div class="row justify-content-center">
        <div class="card shadow p-4 register-card">
            <h3 class="text-center mb-2 title">🌾 SUKATANI</h3>
            <p class="text-center text-muted mb-4">Pendaftaran Akun Baru</p>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center small"><?= htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form method="POST" action="prosesregister.php">
                <div class="mb-3">
                    <input type="text" name="namaLengkap" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="mb-4">
                    <input type="password" name="confirmPassword" class="form-control" placeholder="Konfirmasi Password" required>
                </div>
                <button type="submit" class="btn btn-success w-100 mb-3">Daftar Sekarang</button>
            </form>

            <hr>
            <p class="text-center small text-muted mb-0">
                Sudah punya akun? <a href="login.php" class="text-success text-decoration-none fw-bold">Login di sini</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>