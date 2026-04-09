<?php
session_start();
require 'proseskoneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Proses form peminjaman jika POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_peminjam = trim($_POST['nama']);
    $nama_alat     = $_POST['alat'];
    $tanggal_pinjam = $_POST['tanggal'];
    $lama_pinjam   = intval($_POST['lama']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO peminjaman (nama_peminjam, nama_alat, tanggal_pinjam, lama_pinjam) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $nama_peminjam, $nama_alat, $tanggal_pinjam, $lama_pinjam);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?success=Peminjaman+berhasil+dikirim!");
        exit;
    } else {
        $error = "Gagal menyimpan data peminjaman!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Peminjaman Alat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f1f8f4;
}

.card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}
</style>

</head>
<body>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let today = new Date().toISOString().split("T")[0];
    document.getElementById("tanggal").setAttribute("min", today);
});
</script>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
<div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">🌾 SUKATANI</a>
    <div>
        <span class="text-white me-3">Halo, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</span>
        <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

<h2 class="text-center mb-4 fw-bold">Daftar Alat Pertanian</h2>

<?php if(isset($error)): ?>
    <div class="alert alert-danger text-center"><?= $error; ?></div>
<?php endif; ?>

<div class="row g-4">

<!-- CARD 1 -->
<div class="col-md-4">
<div class="card shadow h-100">
<img src="tractor.jpg.png" class="card-img-top">
<div class="card-body text-center">
<h5 class="card-title">Traktor</h5>
<p class="card-text">Alat untuk membajak sawah dengan cepat dan efisien.</p>
<button class="btn btn-success btn-sm" onclick="pilihAlat('Traktor')">Pilih</button>
</div>
</div>
</div>

<!-- CARD 2 -->
<div class="col-md-4">
<div class="card shadow h-100">
<img src="combin.jpg.jpg" class="card-img-top">
<div class="card-body text-center">
<h5 class="card-title">Mesin Panen</h5>
<p class="card-text">Mempermudah proses panen padi secara otomatis.</p>
<button class="btn btn-success btn-sm" onclick="pilihAlat('Mesin Panen')">Pilih</button>
</div>
</div>
</div>

<!-- CARD 3 -->
<div class="col-md-4">
<div class="card shadow h-100">
<img src="diesel.jpg.webp" class="card-img-top">
<div class="card-body text-center">
<h5 class="card-title">Pompa Air</h5>
<p class="card-text">Digunakan untuk mengairi sawah dengan efisien.</p>
<button class="btn btn-success btn-sm" onclick="pilihAlat('Pompa Air')">Pilih</button>
</div>
</div>
</div>

</div>

<!-- FORM -->
<div class="mt-5">
<h3 class="text-center mb-3">Form Peminjaman</h3>

<p class="text-center text-muted">
Silakan pilih alat di atas, lalu isi form berikut
</p>

<div class="col-md-6 mx-auto card shadow p-4">

<form method="POST" action="alat.php">

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="nama" class="form-control" placeholder="Masukkan nama" 
       value="<?= htmlspecialchars($_SESSION['nama']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Pilih Alat</label>
<select name="alat" id="selectAlat" class="form-select">
<option value="Traktor">Traktor</option>
<option value="Mesin Panen">Mesin Panen</option>
<option value="Pompa Air">Pompa Air</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Tanggal Pinjam</label>
<input type="date" id="tanggal" name="tanggal" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Lama Pinjam (hari)</label>
<input type="number" name="lama" class="form-control" min="1" required>
</div>

<button type="submit" class="btn btn-success w-100">Kirim</button>

</form>

</div>
</div>

</div>

<!-- FOOTER -->
<footer class="bg-success text-white text-center p-3 mt-5">
© 2026 SUKATANI
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Tombol Pilih otomatis set dropdown
function pilihAlat(namaAlat) {
    document.getElementById("selectAlat").value = namaAlat;
    document.querySelector(".mt-5").scrollIntoView({ behavior: 'smooth' });
}
</script>

</body>
</html>