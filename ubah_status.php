<?php
session_start();
include "koneksi.php";

// cek admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = intval($_GET['id']);
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE pesanan SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}
?>
