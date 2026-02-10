<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout Berhasil</title>
    <link rel="stylesheet" href="../assets/style.css">
    <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Logout Berhasil</h2>
    <p style="margin-bottom:20px;">
      Anda telah keluar dari sistem koperasi dengan aman.
    </p>

    <p style="font-size:14px;color:#777;">
      Anda akan diarahkan ke halaman login...
    </p>

    <a href="login.php" class="btn">Login Kembali</a>
  </div>
</div>

</body>
</html>
