<?php
// users/hapus.php  (DELETE - versi SOFT DELETE, Latihan 2)
// Controller murni: tanpa HTML, selalu berakhir dengan redirect.
require_once '../config/koneksi.php';
requireLogin();

// ── Ambil ID dan paksa ke integer ──
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: dataUser.php?msg=id_invalid');
    exit;
}

// ── Token CSRF ──
if (!csrfValid($_GET['token'] ?? '')) {
    header('Location: dataUser.php?msg=csrf');
    exit;
}

// ── Latihan 4: hanya boleh menghapus data milik sendiri ──
if ($id !== (int)$_SESSION['user_id']) {
    header('Location: dataUser.php?msg=forbidden');
    exit;
}

// ── Cek apakah data ada (dan belum diarsip) ──
$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
if (!$cek) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$ada = mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0;
mysqli_stmt_close($cek);

if (!$ada) {
    header('Location: dataUser.php?msg=not_found');
    exit;
}

// ── SOFT DELETE: tandai, bukan hapus sungguhan ──
$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 1, deleted_at = NOW() WHERE id = ?');
if (!$stmt) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    // Karena hanya bisa menghapus akun sendiri, akhiri sesi agar tidak login dengan akun terarsip
    $_SESSION = [];
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}
mysqli_stmt_close($stmt);
header('Location: dataUser.php?msg=error');
exit;
