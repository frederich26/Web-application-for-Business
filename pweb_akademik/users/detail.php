<?php
// users/detail.php  (READ - satu pengguna)
require_once '../config/koneksi.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dataUser.php?msg=id_invalid');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT id, name, email, address FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) {
    header('Location: dataUser.php?msg=not_found');
    exit;
}
$milikku = ((int)$user['id'] === (int)$_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail - <?= e($user['name']) ?></title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div><a href="dataUser.php">← Kembali</a><a href="../auth/logout.php">Logout</a></div>
</nav>
<div class="form-card">
  <h2>Detail Pengguna</h2>
  <table class="detail">
    <tr><th>ID</th><td>#<?= (int)$user['id'] ?></td></tr>
    <tr><th>Nama</th><td><?= e($user['name']) ?></td></tr>
    <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
    <tr><th>Alamat</th><td><?= nl2br(e($user['address'])) ?></td></tr>
  </table>
  <?php if ($milikku): ?>
    <div style="margin-top:15px"><a href="edit.php?id=<?= (int)$user['id'] ?>" class="btn btn-success">Edit Data</a></div>
  <?php endif; ?>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
