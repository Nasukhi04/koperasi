<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Anggota | Sistem Koperasi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="auth-container">
  <div class="auth-box">
    <h2>Register Anggota</h2>

    <form method="POST" action="register_proses.php">
      <input name="nama" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="Email Aktif" required>
      <input type="password" name="password" placeholder="Password" required>

      <button class="btn">Daftar</button>
    </form>

    <p style="margin-top:15px;font-size:14px;">
      Sudah punya akun?
      <a href="login.php">Login di sini</a>
    </p>
  </div>
</div>

</body>
</html>
