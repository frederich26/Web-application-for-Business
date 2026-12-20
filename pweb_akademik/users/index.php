<?php
// users/index.php  (Dashboard)
require_once '../config/koneksi.php';
requireLogin();

$total   = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM users WHERE is_deleted = 0'))[0];
$diarsip = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM users WHERE is_deleted = 1'))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - PWeb Akademik</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div>
    <a href="dataUser.php">Data User</a>
    <a href="arsip.php">Arsip</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>
<div class="container">
  <div class="table-wrapper">
    <h2 style="color:#1F4E79">Halo, <?= e($_SESSION['user_name'] ?? 'Pengguna') ?> 👋</h2>
    <p style="margin:10px 0 20px;color:#666">Pengguna aktif: <span class="badge"><?= (int)$total ?></span>
       Diarsipkan: <span class="badge" style="background:#6c757d"><?= (int)$diarsip ?></span></p>
    <a href="dataUser.php" class="btn btn-primary">Lihat Daftar Pengguna</a>
    <a href="edit.php?id=<?= (int)$_SESSION['user_id'] ?>" class="btn btn-success" style="margin-left:6px">Edit Profil Saya</a>
  </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
