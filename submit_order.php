<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "koneksi.php";

// helper swal
function showSwal($icon, $title, $text, $redirect, $timer = null, $confirm = true) {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset='UTF-8'>
      <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
      <script>
        Swal.fire({
          icon: '$icon',
          title: '$title',
          text: '$text',"
          . ($confirm ? "confirmButtonText: 'OK'," : "showConfirmButton: false,") .
          ($timer ? "timer: $timer," : "") .
        "}).then(() => {
          window.location = '$redirect';
        });
      </script>
    </body>
    </html>";
    exit();
}

// cek login
if (!isset($_SESSION['user_id'])) {
    showSwal("warning", "Login Diperlukan", "Harus login dulu untuk memesan.", "login.php");
}

$user_id = $_SESSION['user_id'];

// cek pesanan aktif
$cek = $conn->prepare("
    SELECT id
    FROM pesanan
    WHERE user_id = ?
      AND (
        status LIKE 'menunggu%' OR
        status LIKE 'dibuat%' OR
        status LIKE 'diantar%'
      )
    LIMIT 1
");
$cek->bind_param("i", $user_id);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    showSwal("warning", "Pesanan Aktif", "Anda masih memiliki pesanan yang sedang diproses. Selesaikan dulu sebelum membuat pesanan baru.", "profil.php");
}

// ambil data dari form
$nama       = $_POST['nama'] ?? '';
$telepon    = $_POST['telepon'] ?? '';
$lokasi     = $_POST['lokasi'] ?? '';
$kelas      = $_POST['kelas'] ?? null;
$catatan    = $_POST['catatan'] ?? null;
$pembayaran = $_POST['pembayaran'] ?? 'COD';
$status     = 'menunggu';

// handle sekolah_dalam / sekolah_luar supaya tidak dobel
$sekolah_dalam = null;
$sekolah_luar  = null;

if ($lokasi === 'dalam_sekolah') {
    $sekolah_dalam = $_POST['sekolah_dalam'] ?? 'SMK FATAHILLAH';
} elseif ($lokasi === 'luar_sekolah') {
    $sekolah_luar = $_POST['sekolah_luar'] ?? '';
}

// mulai transaksi
$conn->begin_transaction();

try {
    // 1. simpan pesanan utama
    $sql = "INSERT INTO pesanan 
            (user_id, nama, telepon, lokasi, kelas, sekolah_dalam, sekolah_luar, catatan, pembayaran, status, tanggal) 
            VALUES (?,?,?,?,?,?,?,?,?,?,NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "isssssssss",
        $user_id,
        $nama,
        $telepon,
        $lokasi,
        $kelas,
        $sekolah_dalam,
        $sekolah_luar,
        $catatan,
        $pembayaran,
        $status
    );
    $stmt->execute();
    $pesanan_id = $stmt->insert_id;

    // 2. simpan detail menu + cek stok
    foreach ($_POST['menu'] as $menu => $item) {
        $jumlah = (int)$item['jumlah'];
        if ($jumlah > 0) {
            // cek stok
            $cekStok = $conn->prepare("SELECT stok FROM menu WHERE LOWER(nama) = LOWER(?) LIMIT 1");
            $cekStok->bind_param("s", $menu);
            $cekStok->execute();
            $resultStok = $cekStok->get_result();
            $rowStok = $resultStok->fetch_assoc();
            $stokSekarang = $rowStok['stok'] ?? 0;

            if ($stokSekarang < $jumlah) {
                $conn->rollback();
                showSwal("error", "Stok Tidak Cukup", "Stok $menu tidak mencukupi! Sisa stok: $stokSekarang", "index.php#pesan");
            }

            // simpan detail
            $sql2  = "INSERT INTO pesanan_detail (pesanan_id, menu, jumlah) VALUES (?,?,?)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("isi", $pesanan_id, $menu, $jumlah);
            $stmt2->execute();

            // kurangi stok
            $qStok = $conn->prepare("UPDATE menu SET stok = stok - ? WHERE LOWER(nama) = LOWER(?)");
            $qStok->bind_param("is", $jumlah, $menu);
            $qStok->execute();
        }
    }

    // commit
    $conn->commit();
    showSwal("success", "Pesanan Berhasil", "Pesanan Anda sudah masuk dan sedang diproses.", "profil.php", 2000, false);

} catch (Exception $e) {
    $conn->rollback();
    showSwal("error", "Terjadi Kesalahan", "Pesanan gagal diproses.", "index.php#pesan");
}
