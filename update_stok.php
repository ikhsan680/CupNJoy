<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $stok = (int)$_POST['stok'];

    $stmt = $conn->prepare("UPDATE menu SET stok = ? WHERE id = ?");
    $stmt->bind_param("ii", $stok, $id);
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?msg=stok_updated");
        exit;
    } else {
        echo "Gagal update stok!";
    }
}
?>
