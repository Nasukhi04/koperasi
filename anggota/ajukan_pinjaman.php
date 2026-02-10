<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Pinjaman | Sistem Koperasi</title>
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
    <h2>Ajukan Pinjaman</h2>

    <!-- FORM ASLI (FUNGSI TETAP) -->
    <form method="POST" action="simpan_pinjaman.php">

      <div class="form-group">
        <label>Jumlah Pinjaman</label>
        <input type="number" name="jumlah" placeholder="Contoh: 5000000" required>
      </div>

      <div class="form-group">
        <label>Tenor (bulan)</label>
        <input type="number" name="tenor" placeholder="Contoh: 12" required>
      </div>

      <button type="submit" class="btn">Ajukan Pinjaman</button>

    </form>
  </div>
</div>

</body>
</html>
