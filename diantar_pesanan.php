<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = $_POST['id'];
    $alasan = $_POST['alasan'];

    // status + alasan dalam 1 kolom
    $status = "diantar (" . $alasan . ")";

    $stmt = $conn->prepare("UPDATE pesanan SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "Akses tidak valid.";
}
