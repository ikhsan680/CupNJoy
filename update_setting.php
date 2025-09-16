<?php
session_start();
require 'koneksi.php';
// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
$user_id = $_SESSION['user_id'];
// Ambil input
$nama_baru = trim($_POST['nama_baru']);
$email_baru = trim($_POST['email_baru']);
$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
// Validasi dan update
$err = '';
if ($nama_baru) {
  $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
  $stmt->bind_param("si", $nama_baru, $user_id);
  $stmt->execute();
}
if ($email_baru) {
  $stmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
  $stmt->bind_param("si", $email_baru, $user_id);
  $stmt->execute();
}
if ($password_lama && $password_baru) {
  // Cek pass lama benar
  $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->bind_result($hash);
  $stmt->fetch();
  $stmt->close();   
  if (password_verify($password_lama, $hash)) {
    $new_hash = password_hash($password_baru, PASSWORD_DEFAULT);
    $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt2->bind_param("si", $new_hash, $user_id);
    $stmt2->execute();
  } else {
    $err = "Password lama salah!";
  }
}
if ($err) {
  header("Location: profil.php?err=" . urlencode($err));
} else {
  header("Location: profil.php?msg=" . urlencode("Berhasil update data"));
}
exit;
?>