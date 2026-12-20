<?php
// users/dataUser.php  (READ + tombol Edit/Hapus + notifikasi)
require_once '../config/koneksi.php';
requireLogin();

$myId = (int)$_SESSION['user_id'];

// Tangkap pesan notifikasi dari redirect
$msg = $_GET['msg'] ?? '';
$notif = '';
$notifType = '';
switch ($msg) {
    case 'deleted':   $notif = 'Data berhasil dihapus (dipindahkan ke arsip).'; $notifType = 'success'; break;
    case 'updated':   $notif = 'Data berhasil diperbarui.';                   $notifType = 'success'; break;
    case 'not_found': $notif = 'Data tidak ditemukan.';                       $notifType = 'error';   break;
    case 'id_invalid':$notif = 'ID tidak valid.';                             $notifType = 'error';   break;
    case 'forbidden': $notif = 'Akses ditolak! Anda hanya boleh mengubah/menghapus data milik sendiri.'; $notifType = 'error'; break;
    case 'csrf':      $notif = 'Permintaan tidak valid (token tidak cocok).'; $notifType = 'error';   break;
    case 'error':     $notif = 'Terjadi kesalahan sistem.';                   $notifType = 'error';   break;
}

// Hanya data yang belum di-soft delete
$result = mysqli_query($conn, 'SELECT * FROM users WHERE is_deleted = 0 ORDER BY id DESC');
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
<title>Data Users - PWeb Akademik</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div>
    <a href="arsip.php">Arsip</a>
    <a href="../auth/register.php">+ Tambah User</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2 style="margin-bottom:20px;color:#1F4E79">Daftar Pengguna
      <span class="badge"><?= count($users) ?></span></h2>

    <?php if ($notif): ?>
      <div class="alert alert-<?= e($notifType) ?>"><?= e($notif) ?></div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
      <p style="text-align:center;color:#888">Belum ada data pengguna.</p>
    <?php else: ?>
    <div class="table-responsive">
      <table>
        <thead>
          <tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($users as $user): $milikku = ((int)$user['id'] === $myId); ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($user['name']) ?><?= $milikku ? ' <span class="badge">Anda</span>' : '' ?></td>
            <td><?= e($user['email']) ?></td>
            <td><?= e($user['address']) ?></td>
            <td>
              <a href="detail.php?id=<?= (int)$user['id'] ?>" class="btn btn-primary"
                 style="font-size:12px;padding:5px 10px">Detail</a>
              <?php if ($milikku): ?>
                <a href="edit.php?id=<?= (int)$user['id'] ?>" class="btn"
                   style="font-size:12px;padding:5px 10px;background:#28a745;color:white;margin-left:5px">Edit</a>
                <a href="javascript:void(0)"
                   onclick="konfirmasiHapus(<?= (int)$user['id'] ?>, '<?= e($token) ?>')"
                   class="btn btn-danger" style="margin-left:5px">Hapus</a>
              <?php else: ?>
                <span class="btn btn-disabled" style="margin-left:5px" title="Akses ditolak">Edit</span>
                <span class="btn btn-disabled" style="margin-left:5px" title="Akses ditolak">Hapus</span>
              <?php endif; ?>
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
