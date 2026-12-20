<?php
// index.php (halaman utama)
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PWeb Akademik</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="brand">PWeb Akademik</a>
  <div>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="users/index.php">Dashboard</a>
      <a href="auth/logout.php">Logout</a>
    <?php else: ?>
      <a href="auth/login.php">Login</a>
      <a href="auth/register.php">Register</a>
    <?php endif; ?>
  </div>
</nav>
<div class="form-card" style="text-align:center">
  <h2>Selamat Datang</h2>
  <p style="color:#666">Aplikasi CRUD Pemrograman Website<br>Universitas Widya Gama Malang</p>
</div>
</body>
</html>
