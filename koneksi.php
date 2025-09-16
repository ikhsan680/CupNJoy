<?php
$host = "localhost";
$user = "root";      // ganti kalau pakai hosting
$pass = "";          // password MySQL
$db   = "cupnjoy";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
