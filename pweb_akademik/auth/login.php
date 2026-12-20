<?php
// auth/login.php  (READ + verifikasi)
require_once '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ../users/index.php');
    exit;
}

$error = '';
$info  = (($_GET['msg'] ?? '') === 'registered') ? 'Registrasi berhasil, silakan login.' : '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $error = 'Email dan password wajib diisi!';
    } else {
        // is_deleted = 0 : akun yang di-soft delete tidak bisa login
        $stmt = mysqli_prepare($conn, 'SELECT id, name, password FROM users WHERE email = ? AND is_deleted = 0 LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($u && password_verify($pass, $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$u['id'];
            $_SESSION['user_name'] = $u['name'];
            header('Location: ../users/index.php');
            exit;
        }
        $error = 'Email atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - PWeb Akademik</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
  <a href="../index.php" class="brand">PWeb Akademik</a>
  <div><a href="register.php">Register</a></div>
</nav>
<div class="form-card">
  <h2>Login</h2>
  <?php if ($info): ?><div class="alert alert-success"><?= e($info) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="login.php">
    <div class="form-group"><label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>"></div>
    <div class="form-group"><label for="password">Password</label>
      <input type="password" id="password" name="password"></div>
    <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
  </form>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
