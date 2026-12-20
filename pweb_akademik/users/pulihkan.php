<?php
// users/pulihkan.php  (Bonus Latihan 2: restore soft delete)
require_once '../config/koneksi.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: arsip.php?msg=not_found');
    exit;
}
if (!csrfValid($_GET['token'] ?? '')) {
    header('Location: arsip.php?msg=csrf');
    exit;
}

$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 0, deleted_at = NULL WHERE id = ? AND is_deleted = 1');
if (!$stmt) {
    die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$berubah = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

header('Location: arsip.php?msg=' . ($berubah > 0 ? 'restored' : 'not_found'));
exit;
