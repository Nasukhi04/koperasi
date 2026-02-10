<?php
session_start();
include '../config/database.php';

$email    = $_POST['email'];
$password = md5($_POST['password']);

$q = mysqli_query($conn,"
    SELECT * FROM users 
    WHERE email='$email' AND password='$password'
");

$data = mysqli_fetch_assoc($q);

if($data){
    $_SESSION['user'] = $data;

    if($data['role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../anggota/dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Gagal</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Login Gagal</h2>
    <p style="margin-bottom:20px;">
      Email atau password yang Anda masukkan <b>tidak valid</b>.
    </p>

    <a href="login.php" class="btn">Coba Login Lagi</a>
  </div>
</div>

</body>
</html>
