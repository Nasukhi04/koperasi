<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';
$q = mysqli_query($conn,"SELECT * FROM pinjaman WHERE status='disetujui'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bayar Angsuran | Sistem Koperasi</title>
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
    <h2>Bayar Angsuran</h2>

    <!-- FORM ASLI (FUNGSI TETAP) -->
    <form method="POST" action="simpan_angsuran.php">

      <div class="form-group">
        <label>Pilih Pinjaman</label>
        <select name="id" required>
          <option value="">-- Pilih Pinjaman --</option>
          <?php while($d = mysqli_fetch_assoc($q)){ ?>
            <option value="<?= $d['id_pinjaman']; ?>">
              Pinjaman #<?= $d['id_pinjaman']; ?> - Rp <?= number_format($d['jumlah'],0,',','.'); ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group">
        <label>Jumlah Bayar</label>
        <input type="number" name="bayar" placeholder="Contoh: 500000" required>
      </div>

      <button type="submit" class="btn">Bayar Angsuran</button>

    </form>

  </div>
</div>

</body>
</html>
