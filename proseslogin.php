<?php
session_start();
require 'proseskoneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            header("Location: dashboard.php");
            exit;
        } else {
            header("Location: login.php?error=Password+salah!");
            exit;
        }
    } else {
        header("Location: login.php?error=Username+tidak+ditemukan!");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>