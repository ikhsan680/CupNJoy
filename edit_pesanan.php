<?php
session_start();
require 'koneksi.php';

// --- Cek login ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$pesanan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// --- fungsi normalisasi ---
function normalizeMenu($menu) {
    return strtolower(str_replace(' ', '_', $menu));
}
function denormalizeMenu($menu_key) {
    return ucwords(str_replace('_', ' ', $menu_key));
}

// --- Fungsi ambil stok ---
function getStok($conn, $namaMenu) {
    $sql = "SELECT stok FROM menu WHERE LOWER(nama) = LOWER(?) LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $namaMenu);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['stok'] ?? 0;
}

// --- Ambil data pesanan utama ---
$stmt = $conn->prepare("SELECT * FROM pesanan WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $pesanan_id, $user_id);
$stmt->execute();
$result  = $stmt->get_result();
$pesanan = $result->fetch_assoc();

if (!$pesanan) {
    echo "Pesanan tidak ditemukan atau bukan milik Anda.";
    exit();
}

// --- Ambil detail pesanan ---
$detail = [];
$stmtDet = $conn->prepare("SELECT * FROM pesanan_detail WHERE pesanan_id=?");
$stmtDet->bind_param("i", $pesanan_id);
$stmtDet->execute();
$result_detail = $stmtDet->get_result();
while ($row = $result_detail->fetch_assoc()) {
    $key = normalizeMenu($row['menu']); // "Milk Tea" → "milk_tea"
    $detail[$key] = $row['jumlah'];
}

// --- Ambil stok tiap menu ---
$stokMilkTea = getStok($conn, 'Milk Tea');
$stokSalad   = getStok($conn, 'Salad');

// --- Hitung jumlah lama agar tetap bisa edit walau stok habis ---
$jumlahMilkTeaLama = $detail['milk_tea'] ?? 0;
$jumlahSaladLama   = $detail['salad'] ?? 0;

$maxMilkTea = $stokMilkTea + $jumlahMilkTeaLama;
$maxSalad   = $stokSalad + $jumlahSaladLama;

// --- Proses update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telepon = $_POST['telepon'];
    $kelas   = $_POST['kelas'];
    $lokasi  = $_POST['lokasi'];
    $catatan = $_POST['catatan'] ?? null;

    // Pastikan hanya salah satu yang tersimpan
    $sekolah_dalam = null;
    $sekolah_luar  = null;
    if ($lokasi === "dalam_sekolah") {
        $sekolah_dalam = $_POST['sekolah_dalam'] ?? null;
    } elseif ($lokasi === "luar_sekolah") {
        $sekolah_luar = $_POST['sekolah_luar'] ?? null;
    }

    // Update pesanan utama
    $sql = "UPDATE pesanan 
            SET telepon=?, kelas=?, lokasi=?, sekolah_dalam=?, sekolah_luar=?, catatan=? 
            WHERE id=? AND user_id=?";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("ssssssii", $telepon, $kelas, $lokasi, $sekolah_dalam, $sekolah_luar, $catatan, $pesanan_id, $user_id);
    $stmt2->execute();

    // Ambil jumlah lama sebelum dihapus
    $oldDetail = [];
    $stmtOld = $conn->prepare("SELECT menu, jumlah FROM pesanan_detail WHERE pesanan_id=?");
    $stmtOld->bind_param("i", $pesanan_id);
    $stmtOld->execute();
    $resultOld = $stmtOld->get_result();
    while ($rowOld = $resultOld->fetch_assoc()) {
        $oldDetail[strtolower($rowOld['menu'])] = $rowOld['jumlah'];
    }

    // Hapus detail lama
    $stmtDel = $conn->prepare("DELETE FROM pesanan_detail WHERE pesanan_id=?");
    $stmtDel->bind_param("i", $pesanan_id);
    $stmtDel->execute();

    // Insert ulang detail + update stok
    if (isset($_POST['menu'])) {
        foreach ($_POST['menu'] as $menu_key => $item) {
            $jumlahBaru = (int)$item['jumlah'];
            $db_menu    = denormalizeMenu($menu_key); // "milk_tea" → "Milk Tea"
            $namaMenuDB = strtolower($db_menu);

            $jumlahLama = $oldDetail[$namaMenuDB] ?? 0;
            $selisih    = $jumlahBaru - $jumlahLama;

            // Update stok menu (kurangi atau tambah sesuai selisih)
            if ($selisih != 0) {
                $stmtStok = $conn->prepare("UPDATE menu SET stok = stok - ? WHERE LOWER(nama) = LOWER(?)");
                $stmtStok->bind_param("is", $selisih, $db_menu);
                $stmtStok->execute();
            }

            // Simpan detail baru jika ada jumlah
            if ($jumlahBaru > 0) {
                $stmt3 = $conn->prepare("INSERT INTO pesanan_detail (pesanan_id, menu, jumlah) VALUES (?,?,?)");
                $stmt3->bind_param("isi", $pesanan_id, $db_menu, $jumlahBaru);
                $stmt3->execute();
            }
        }
    }

    header("Location: profil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pesanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style/editPesanan.css">
  <link rel="stylesheet" href="style/footer.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="shortcut icon" href="image/favicon.ico" type="image/x-icon">
  <link rel="icon" type="image/png" sizes="16x16" href="image/favicon-16x16.png">
  <link rel="icon" type="image/png" sizes="32x32" href="image/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="48x48" href="image/favicon-48x48.png">
  <link rel="icon" type="image/png" sizes="64x64" href="image/favicon-64x64.png">
  <link rel="apple-touch-icon" sizes="180x180" href="image/favicon-180x180.png">
  <link rel="icon" type="image/png" sizes="192x192" href="image/favicon-192x192.png">
  <link rel="icon" type="image/png" sizes="512x512" href="image/favicon-512x512.png">
</head>
<body>
  <main>
    <div class="overlay">
      <div class="edit-card">
        <div class="back-home">
          <a href="profil.php" class="btn-back">← Kembali ke Profil</a>
        </div>
        <h2>Edit Pesanan</h2>
        <form method="POST" class="order-form">
          <div class="form-group">
            <label>Nomor WhatsApp</label>
            <input type="tel" name="telepon" required value="<?= htmlspecialchars($pesanan['telepon']) ?>">
          </div>
          <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required value="<?= htmlspecialchars($pesanan['kelas']) ?>">
          </div>
          <div class="form-group">
            <label>Lokasi</label>
            <select name="lokasi" required>
              <option value="dalam_sekolah" <?= $pesanan['lokasi']=='dalam_sekolah'?'selected':'' ?>>Dalam Sekolah</option>
              <option value="luar_sekolah" <?= $pesanan['lokasi']=='luar_sekolah'?'selected':'' ?>>Luar Sekolah</option>
            </select>
          </div>
          <div class="form-group" id="input-sekolah-dalam" <?= $pesanan['lokasi']=='dalam_sekolah'?'':'style="display:none;"' ?>>
            <label>Sekolah (Dalam)</label>
            <select name="sekolah_dalam">
              <option value="SMK FATAHILLAH" <?= $pesanan['sekolah_dalam']=='SMK FATAHILLAH'?'selected':'' ?>>SMK FATAHILLAH</option>
            </select>
          </div>
          <div class="form-group" id="input-sekolah-luar" <?= $pesanan['lokasi']=='luar_sekolah'?'':'style="display:none;"' ?>>
            <label>Sekolah / Alamat Lengkap (Luar)</label>
            <input type="text" name="sekolah_luar" value="<?= $pesanan['lokasi']=='luar_sekolah'?htmlspecialchars($pesanan['sekolah_luar']):'' ?>">
          </div>
          <div class="form-group">
            <label>Catatan</label>
            <input type="text" name="catatan" value="<?= htmlspecialchars($pesanan['catatan']) ?>">
          </div>
          
          <div class="form-group">
            <label>Menu</label>
            <div class="menu-options">
              <div class="menu-item">
                <img src="milk_tea.png" alt="Milk Tea">
                <span>Milk Tea</span>
                <input 
                  type="number" 
                  name="menu[milk_tea][jumlah]" 
                  value="<?= $jumlahMilkTeaLama ?>" 
                  min="0" 
                  max="<?= $maxMilkTea ?>" 
                  required
                >
                <p class="stok">Stok tersedia: <?= $stokMilkTea ?> | Pesanan lama: <?= $jumlahMilkTeaLama ?></p>
              </div>
              <div class="menu-item">
                <img src="WhatsApp Image 2025-08-27 at 20.47.57_e0bbddbd.jpg" alt="Salad">
                <span>Salad</span>
                <input 
                  type="number" 
                  name="menu[salad][jumlah]" 
                  value="<?= $jumlahSaladLama ?>" 
                  min="0" 
                  max="<?= $maxSalad ?>" 
                  required
                >
                <p class="stok">Stok tersedia: <?= $stokSalad ?> | Pesanan lama: <?= $jumlahSaladLama ?></p>
              </div>
            </div>
          </div>

          <button type="submit" class="btn-edit">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </main>

  <!-- FOOTER SECTION -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-brand">
        <h3>CupNJoy.</h3>
        <p>Nikmati setiap momen lezat bersama kami.</p>
      </div>
      <div class="footer-contact">
        <h4>Kontak</h4>
        <p>Kampung Tengah</p>
        <p><i class="fa-solid fa-phone"></i> 0858-7098-0309</p>
        <p><i class="fa-solid fa-envelope"></i> cupnjoyid@gmail.com</p>
      </div>
      <div class="footer-social">
        <h4>Ikuti Kami</h4>
        <a href="https://www.smkfatahillahcileungsi.sch.id/" target="_blank"><i class="fa-solid fa-globe"></i></a>
        <a href="https://instagram.com/cupnjoyid" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://wa.me/085870980309" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 CupNJoy. All Rights Reserved.</p>
    </div>
  </footer>

  <script>
    document.querySelector('select[name="lokasi"]').addEventListener('change', function() {
      document.getElementById('input-sekolah-dalam').style.display = this.value=='dalam_sekolah'?'block':'none';
      document.getElementById('input-sekolah-luar').style.display = this.value=='luar_sekolah'?'block':'none';
    });
  </script>
</body>
</html>
