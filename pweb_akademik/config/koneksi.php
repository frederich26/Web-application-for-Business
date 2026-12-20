<?php
// config/koneksi.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'pweb_akademik';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Wajib login. Panggil di atas setiap halaman yang dilindungi. */
function requireLogin($loginPath = '../auth/login.php') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $loginPath);
        exit;
    }
}

/** Escape output (anti XSS) */
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/** Token CSRF */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrfValid($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}
