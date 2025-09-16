<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    // Kembalikan status ke "menunggu" dan kosongkan waktu_selesai
    $stmt = $conn->prepare("UPDATE pesanan SET status='menunggu', waktu_selesai=NULL WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit;
} else {
    echo "Akses tidak valid.";
}
