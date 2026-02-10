<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Anggota | Sistem Koperasi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h3>Koperasi</h3>
  <a href="dashboard.php">Dashboard</a>
  <a href="ajukan_pinjaman.php">Ajukan Pinjaman</a>
  <a href="bayar_angsuran.php">Bayar Angsuran</a>
  <a href="../auth/logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
  <div class="card">
    <h2>Dashboard Anggota</h2>
    <p>
      Halo, <b><?= $_SESSION['user']['nama']; ?></b><br>
      Selamat datang di sistem informasi koperasi.
    </p>
  </div>
</div>

</body>
</html>
