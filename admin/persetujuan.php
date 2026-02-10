<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Persetujuan Pinjaman | Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- SIDEBAR -->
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
    <h2>Persetujuan Pinjaman</h2>

    <table>
      <tr>
        <th>ID Pinjaman</th>
        <th>Jumlah Pinjaman</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>

      <?php
      $q = mysqli_query($conn,"SELECT * FROM pinjaman WHERE status='pending'");
      while($d = mysqli_fetch_assoc($q)){
      ?>
      <tr>
        <td><?= $d['id_pinjaman']; ?></td>
        <td>Rp <?= number_format($d['jumlah'],0,',','.'); ?></td>
        <td><?= ucfirst($d['status']); ?></td>
        <td>
          <a class="btn" href="setujui.php?id=<?= $d['id_pinjaman']; ?>">
            Setujui
          </a>
        </td>
      </tr>
      <?php } ?>

      <?php if(mysqli_num_rows($q) == 0){ ?>
      <tr>
        <td colspan="4" style="text-align:center;">Tidak ada pengajuan pinjaman</td>
      </tr>
      <?php } ?>

    </table>

  </div>
</div>

</body>
</html>
