<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = $_POST['id'];
    $alasan = $_POST['alasan'];

    // Simpan alasan langsung di status
    $status = "ditolak ($alasan)";
    $now    = date('Y-m-d H:i:s'); // waktu selesai

    // Update status + waktu selesai
    $stmt = $conn->prepare("
        UPDATE pesanan
        SET status = ?, waktu_selesai = ?
        WHERE id = ?
    ");
    $stmt->bind_param("ssi", $status, $now, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "Akses tidak valid.";
}
?>
