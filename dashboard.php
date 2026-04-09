<?php
session_start();
require 'proseskoneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$nama_user = $_SESSION['nama'];

// Ambil data peminjaman dari database
$result = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY tanggal_pinjam DESC");
$total_peminjaman = mysqli_num_rows($result);

// Ambil total alat unik
$result_alat = mysqli_query($conn, "SELECT COUNT(DISTINCT nama_alat) as total FROM peminjaman");
$row_alat = mysqli_fetch_assoc($result_alat);
$total_alat = $row_alat['total'] ?? 0;

// Ambil tanggal terbaru
$result_tgl = mysqli_query($conn, "SELECT tanggal_pinjam FROM peminjaman ORDER BY tanggal_pinjam DESC LIMIT 1");
$row_tgl = mysqli_fetch_assoc($result_tgl);
$last_tanggal = $row_tgl ? $row_tgl['tanggal_pinjam'] : '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - SUKATANI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
  body {
    background: #e9f5ef;
  }
  .card-summary {
    cursor: default;
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
<div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">🌾 SUKATANI</a>
    <div>
        <span class="text-white me-3">Halo, <?= htmlspecialchars($nama_user); ?> 👋</span>
        <a href="alat.php" class="btn btn-light btn-sm me-2">Pinjam Alat</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-5 p-4 bg-light rounded shadow">

  <h2 class="text-center mb-4">
    <i class="bi bi-speedometer2"></i> Dashboard SUKATANI
  </h2>

  <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success text-center"><?= htmlspecialchars($_GET['success']); ?></div>
  <?php endif; ?>

  <!-- Cards Summary -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card text-white bg-success card-summary mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Jenis Alat</h5>
          <p class="card-text fs-4 fw-bold"><?= $total_alat; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-primary card-summary mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Total Peminjaman</h5>
          <p class="card-text fs-4 fw-bold"><?= $total_peminjaman; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning card-summary mb-3">
        <div class="card-body text-center">
          <h5 class="card-title">Tanggal Terakhir</h5>
          <p class="card-text fs-4 fw-bold"><?= $last_tanggal; ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Data Peminjaman -->
  <h5 class="mb-3"><i class="bi bi-table"></i> Data Peminjaman</h5>
  <table class="table table-striped table-hover text-center">
    <thead class="table-success">
      <tr>
        <th>No</th>
        <th>Nama Peminjam</th>
        <th>Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Lama Pinjam</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // Reset result pointer
      mysqli_data_seek($result, 0);
      $no = 1;
      while ($row = mysqli_fetch_assoc($result)):
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>
        <td><?= htmlspecialchars($row['nama_alat']); ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td><?= $row['lama_pinjam']; ?> hari</td>
      </tr>
      <?php endwhile; ?>

      <?php if ($total_peminjaman === 0): ?>
      <tr>
        <td colspan="5" class="text-muted">Belum ada data peminjaman.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>

</div>

<!-- FOOTER -->
<footer class="bg-success text-white text-center p-3 mt-5">
    © 2026 SUKATANI
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>