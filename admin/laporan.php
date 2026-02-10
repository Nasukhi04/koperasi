<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$q = mysqli_query($conn,"
    SELECT users.nama, pinjaman.jumlah, pinjaman.status
    FROM pinjaman 
    JOIN users ON pinjaman.id_user = users.id_user
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman | Admin</title>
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
    <h2>Laporan Pinjaman Anggota</h2>
    <p>Daftar seluruh pinjaman anggota koperasi.</p>

    <table>
      <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Jumlah Pinjaman</th>
        <th>Status</th>
      </tr>

      <?php
      $no = 1;
      while($d = mysqli_fetch_assoc($q)){
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['nama']; ?></td>
        <td>Rp <?= number_format($d['jumlah'],0,',','.'); ?></td>
        <td><?= ucfirst($d['status']); ?></td>
      </tr>
      <?php } ?>

      <?php if(mysqli_num_rows($q) == 0){ ?>
      <tr>
        <td colspan="4" style="text-align:center;">
          Tidak ada data pinjaman
        </td>
      </tr>
      <?php } ?>

    </table>

  </div>
</div>

</body>
</html>
