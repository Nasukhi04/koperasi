<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Sistem Koperasi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- SIDEBAR ADMIN -->
<div class="sidebar">
  <h3>Admin</h3>
  <a href="dashboard.php">Dashboard</a>
  <a href="persetujuan.php">Persetujuan Pinjaman</a>
  <a href="laporan.php">Laporan</a>
  <a href="../auth/logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
  <div class="card">
    <h2>Dashboard Admin</h2>
    <p>Kelola pinjaman anggota koperasi secara profesional dan aman.</p>
  </div>
</div>

</body>
</html>
