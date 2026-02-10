<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: persetujuan.php");
    exit;
}

$id = $_GET['id'];

/* Update status pinjaman */
mysqli_query($conn,"
    UPDATE pinjaman 
    SET status='disetujui' 
    WHERE id_pinjaman='$id'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjaman Disetujui</title>
    <link rel="stylesheet" href="../assets/style.css">
    <meta http-equiv="refresh" content="2;url=persetujuan.php">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Berhasil</h2>
    <p>Pinjaman telah <b>disetujui</b>.</p>
    <p style="font-size:14px;color:#777">
      Mengalihkan kembali ke halaman persetujuan...
    </p>
    <a href="persetujuan.php" class="btn">Kembali</a>
  </div>
</div>

</body>
</html>
