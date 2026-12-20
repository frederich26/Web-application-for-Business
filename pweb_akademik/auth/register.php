<?php
// auth/register.php  (CREATE)
require_once '../config/koneksi.php';

$error = '';
$name = $email = $address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pass    = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $address === '' || $pass === '') {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        $cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 's', $email);
        mysqli_stmt_execute($cek);
        $r = mysqli_stmt_get_result($cek);
        if (mysqli_num_rows($r) > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn, 'INSERT INTO users (name, email, password, address) VALUES (?,?,?,?)');
            mysqli_stmt_bind_param($ins, 'ssss', $name, $email, $hash, $address);
            if (mysqli_stmt_execute($ins)) {
                header('Location: login.php?msg=registered');
                exit;
            }
            $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($cek);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - PWeb Akademik</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div><a href="login.php">Login</a></div>
</nav>
<div class="form-card">
  <h2>Registrasi Pengguna</h2>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="register.php">
    <div class="form-group"><label for="name">Nama Lengkap</label>
      <input type="text" id="name" name="name" value="<?= e($name) ?>"></div>
    <div class="form-group"><label for="email">Alamat Email</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>"></div>
    <div class="form-group"><label for="address">Alamat Lengkap</label>
      <textarea id="address" name="address" rows="3"><?= e($address) ?></textarea></div>
    <div class="form-group"><label for="password">Password</label>
      <input type="password" id="password" name="password"></div>
    <button type="submit" class="btn btn-primary" style="width:100%">Daftar</button>
  </form>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
