<?php
// index.php
session_start();
if (!isset($_SESSION['user_id'])) {
 header('Location: auth/login.php');
 exit;
}
$user_name = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Dashboard - PWeb Akademik</title>
 <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
 <a href="index.php" class="brand">PWeb Akademik</a>
 <div>
 <span style="color:#cce0f5;font-size:14px">
 Halo, <?= htmlspecialchars($user_name) ?>
 </span>
 <a href="users/dataUser.php">Data Users</a>
 <a href="auth/logout.php">Logout</a>
 </div>
</nav>
<div class="container">
 <div class="table-wrapper">
 <h2 style="color:#1F4E79;margin-bottom:15px">
 Selamat Datang, <?= htmlspecialchars($user_name) ?>!
 </h2>
 <p>
 Anda telah berhasil login sebagai:
 <strong><?= htmlspecialchars($user_email) ?></strong>
 </p>
 <br>
 <a href="users/dataUser.php"
 class="btn btn-primary"
 style="display:inline-block;width:auto">
 Lihat Data Users
 </a>
 </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>