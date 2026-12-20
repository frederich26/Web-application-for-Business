<?php
$server="localhost";
$user= "root";
$pass="";
$database= "database_baru";
$conn=mysqli_connect ($server,$user,$pass,$database);
if (!$conn){
    die("<script>alert('gagal koneksi')</script>");}
?>
<?php
session_start();
require_once '../config/koneksi.php';
$error = '';
$success = '';
$name = '';
$email = '';
$address = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $name = trim($_POST['name'] ?? '');
 $email = trim($_POST['email'] ?? '');

 $password = $_POST['password'] ?? '';
 $konfirm = $_POST['konfirm_password'] ?? '';
 $address = trim($_POST['address'] ?? '');
 if ($name === '' || $email === '' || $password === '' || $address === '') {
 $error = 'Semua field wajib diisi!';
 } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $error = 'Format email tidak valid!';
 } elseif (strlen($password) < 6) {
 $error = 'Password minimal 6 karakter!';
 } elseif ($password !== $konfirm) {
 $error = 'Konfirmasi password tidak cocok!';
 } else {
 $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?
LIMIT 1");
 mysqli_stmt_bind_param($cek, "s", $email);
 mysqli_stmt_execute($cek);
 $result = mysqli_stmt_get_result($cek);
 if (mysqli_num_rows($result) > 0) {
 $error = 'Email sudah terdaftar!';
 } else {
 $password_hash = password_hash($password, PASSWORD_DEFAULT);
 $sql = "INSERT INTO users (name, email, password, address)
 VALUES (?, ?, ?, ?)";
 $stmt = mysqli_prepare($conn, $sql);
 mysqli_stmt_bind_param($stmt, "ssss", $name, $email,
$password_hash, $address);
 if (mysqli_stmt_execute($stmt)) {
 $success = 'Registrasi berhasil! Silakan login.';
 $name = '';
 $email = '';
 $address = '';
 } else {
 $error = 'Registrasi gagal: ' . mysqli_error($conn);
 }
 mysqli_stmt_close($stmt);
 }
 mysqli_stmt_close($cek);
 }
}
?>