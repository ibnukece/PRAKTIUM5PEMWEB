<?php
require 'proseskoneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = $_POST['namaLengkap'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirmPassword'];

    if ($password === $confirm) {
        $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            // Enkripsi password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (nama_lengkap, email, username, password) VALUES ('$nama', '$email', '$username', '$hashed_password')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi berhasil!'); window.location.href='proseslogin.php';</script>";
            } else {
                $error = "Gagal mendaftar!";
            }
        }
    } else {
        $error = "Password tidak cocok!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>REGISTRASI - SUKATANI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { height: 100vh; background: url('sawah.jpg') no-repeat center/cover; display: flex; align-items: center; justify-content: center; }
        .overlay { position: absolute; width: 100%; height: 100%; background: rgba(0,0,0,0.5); top: 0; left: 0; }
        .register-card { position: relative; z-index: 2; border-radius: 20px; backdrop-filter: blur(10px); background: rgba(255,255,255,0.9); }
    </style>
</head>
<body>
<div class="overlay"></div>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4 register-card">
                <h3 class="text-center fw-bold text-success">🌾 SUKATANI</h3>
                <p class="text-center text-muted">Daftar Akun Baru</p>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="text" name="namaLengkap" class="form-control mb-3" placeholder="Nama Lengkap" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                    <input type="password" name="confirmPassword" class="form-control mb-4" placeholder="Konfirmasi Password" required>
                    <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
                </form>
                <hr>
                <p class="text-center small">Sudah punya akun? <a href="proseslogin.php" class="text-success fw-bold">Login</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>