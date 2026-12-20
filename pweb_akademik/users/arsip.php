<?php
// users/arsip.php  (Bonus Latihan 2: daftar data soft-deleted + Pulihkan)
require_once '../config/koneksi.php';
requireLogin();

$msg = $_GET['msg'] ?? '';
$notif = '';
$notifType = 'success';
if ($msg === 'restored')  { $notif = 'Data berhasil dipulihkan.'; }
if ($msg === 'not_found') { $notif = 'Data tidak ditemukan di arsip.'; $notifType = 'error'; }
if ($msg === 'csrf')      { $notif = 'Permintaan tidak valid (token tidak cocok).'; $notifType = 'error'; }
if ($msg === 'error')     { $notif = 'Terjadi kesalahan sistem.'; $notifType = 'error'; }

$result = mysqli_query($conn, 'SELECT * FROM users WHERE is_deleted = 1 ORDER BY deleted_at DESC');
if (!$result) {
    die('Query gagal: ' . mysqli_error($conn));
}
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
$token = csrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Arsip User - PWeb Akademik</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div><a href="dataUser.php">← Data User</a><a href="../auth/logout.php">Logout</a></div>
</nav>
<div class="container">
  <div class="table-wrapper">
    <h2 style="margin-bottom:20px;color:#1F4E79">Arsip Pengguna (Soft Delete)
      <span class="badge"><?= count($users) ?></span></h2>

    <?php if ($notif): ?><div class="alert alert-<?= e($notifType) ?>"><?= e($notif) ?></div><?php endif; ?>

    <?php if (empty($users)): ?>
      <p style="text-align:center;color:#888">Arsip kosong.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table>
        <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Dihapus Pada</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($users as $u): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['deleted_at']) ?></td>
            <td>
              <a class="btn btn-warning"
                 href="pulihkan.php?id=<?= (int)$u['id'] ?>&token=<?= e($token) ?>"
                 onclick="return confirm('Pulihkan data pengguna ini?')">Pulihkan</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
