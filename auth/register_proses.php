<?php
include '../config/database.php';

$nama  = $_POST['nama'];
$email = $_POST['email'];
$pass  = md5($_POST['password']);

mysqli_query($conn,"
    INSERT INTO users VALUES
    (null,'$nama','$email','$pass','anggota')
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Berhasil</title>
    <link rel="stylesheet" href="../assets/style.css">
    <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Registrasi Berhasil</h2>
    <p style="margin-bottom:20px;">
      Akun Anda telah berhasil dibuat.<br>
      Silakan login untuk menggunakan sistem koperasi.
    </p>

    <a href="login.php" class="btn">Login Sekarang</a>
  </div>
</div>

</body>
</html>
