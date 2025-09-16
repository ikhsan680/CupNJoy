<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pesanan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek pesanan milik user?
$stmt = $conn->prepare("SELECT id FROM pesanan WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $pesanan_id, $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo "Pesanan tidak ditemukan atau bukan milik Anda.";
    exit();
}
// Hapus detail dulu, lalu pesanan utama
$conn->query("DELETE FROM pesanan_detail WHERE pesanan_id=$pesanan_id");
$conn->query("DELETE FROM pesanan WHERE id=$pesanan_id AND user_id=$user_id");

header("Location: profil.php");
exit();
?>