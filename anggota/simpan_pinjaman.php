<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$id     = $_SESSION['user']['id_user'];
$jumlah = $_POST['jumlah'];
$tenor  = $_POST['tenor'];

/* Simpan pengajuan pinjaman */
$query = mysqli_query($conn,"
    INSERT INTO pinjaman 
    VALUES (NULL,'$id','$jumlah','$tenor','2.5','pending',CURDATE())
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pengajuan | Sistem Koperasi</title>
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

    <?php if($query){ ?>
      <h2>Pengajuan Berhasil</h2>
      <p>
        Pengajuan pinjaman Anda telah <b>berhasil dikirim</b> dan
        sedang menunggu <b>persetujuan admin</b>.
      </p>

      <ul>
        <li><b>Jumlah Pinjaman:</b> Rp <?= number_format($jumlah,0,',','.'); ?></li>
        <li><b>Tenor:</b> <?= $tenor; ?> bulan</li>
        <li><b>Status:</b> Pending</li>
      </ul>

      <br>
      <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>

    <?php } else { ?>

      <h2>Pengajuan Gagal</h2>
      <p>Terjadi kesalahan saat menyimpan data. Silakan coba kembali.</p>
      <br>
      <a href="ajukan_pinjaman.php" class="btn">Coba Lagi</a>

    <?php } ?>

  </div>
</div>

</body>
</html>
