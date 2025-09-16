<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Ganti password
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password_lama'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed);
    $stmt->fetch();
    $stmt->close();

    if (password_verify($password_lama, $hashed)) {
        $new_hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $update->bind_param("si", $new_hashed, $user_id);
        $update->execute();
        $msg = "Password berhasil diganti!";
    } else {
        $msg = "Password lama salah!";
    }
}

// Ambil riwayat pesanan user
$riwayat = $conn->prepare("SELECT * FROM pesanan WHERE user_id = ? ORDER BY tanggal DESC");
$riwayat->bind_param("i", $user_id);
$riwayat->execute();
$hasil_riwayat = $riwayat->get_result();

function getMenuImg($menu) {
    $menu = strtolower($menu);
    if (strpos($menu, 'milk') !== false) {
        return 'milk_tea.png';
    }
    if (strpos($menu, 'salad') !== false) {
        return 'WhatsApp Image 2025-08-27 at 20.47.57_e0bbddbd.jpg';
    }
    return 'default_menu.png';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya</title>
  <link rel="stylesheet" href="style/profil.css">
  <link rel="stylesheet" href="style/footer.css">
  <link rel="stylesheet" href="style/style2.css">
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
  <header>
      <div class="logo">  
        <img src="image/favicon.ico" alt="Logo" class="logo-img">
      <div class="logo">CupNJoy.</div>
      </div>
      <nav id="nav-menu">
        <ul>
          <li><a href="index.php">Home</a></li>
        </ul>
      </nav>
  </header>

<section class="profile">
 <h2 class="profile-title">Profil Saya</h2>
  <div class="profile-header">
    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=ffecd2&color=bf792b&rounded=true&size=120" alt="Foto Profil" class="profile-picture">
    <div class="profile-info">
      <div class="profile-name"><?= htmlspecialchars($user['username']) ?></div>
      <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
    </div>
  </div>

<!-- Tombol Setelan -->
<button class="btn-setting" id="open-setting-modal">Setelan</button>

<!-- Modal Setelan -->
<div id="setting-modal" class="modal-setting">
  <div class="modal-setting-content">
    <span class="close-setting" id="close-setting-modal">&times;</span>
    <h2>Setelan Akun</h2>
    <form method="POST" class="form-setting" action="update_setting.php">
      <div class="form-group">
        <label>Nama Baru</label>
        <input type="text" name="nama_baru" value="<?= htmlspecialchars($user['username']) ?>">
      </div>
      <div class="form-group">
        <label>Email Baru</label>
        <input type="email" name="email_baru" value="<?= htmlspecialchars($user['email']) ?>">
      </div>
     <!-- Password Lama -->
    <div class="form-group password-wrapper">
      <label>Password Lama</label>
      <input type="password" name="password_lama" id="password_lama">
      <span class="toggle-password" onclick="togglePassword('password_lama', this)">
        <i class="fa-solid fa-eye"></i>
      </span>
    </div>

    <!-- Password Baru -->
    <div class="form-group password-wrapper">
      <label>Password Baru</label>
      <input type="password" name="password_baru" id="password_baru">
      <span class="toggle-password" onclick="togglePassword('password_baru', this)">
        <i class="fa-solid fa-eye"></i>
      </span>
    </div>

      <button type="submit" class="btn-save-setting">Simpan Perubahan</button>
    </form>
  </div>
</div>

  <div class="profil-divider"></div>
  <h3 class="riwayat-title">Riwayat Pesanan</h3>
  <div class="riwayat-pesanan-container">
    <?php if ($hasil_riwayat->num_rows == 0): ?>
      <div class="no-order">Belum ada pesanan.</div>
    <?php else: ?>
      <?php while ($pesanan = $hasil_riwayat->fetch_assoc()): ?>
        <?php
          $stmt_detail = $conn->prepare("SELECT menu, jumlah FROM pesanan_detail WHERE pesanan_id = ?");
          $stmt_detail->bind_param("i", $pesanan['id']);
          $stmt_detail->execute();
          $result_detail = $stmt_detail->get_result();

          $total_item = 0;
          $menus = [];
          while ($row = $result_detail->fetch_assoc()) {
              $menus[] = $row;
              $total_item += $row['jumlah'];
          }
          $stmt_detail->close();
        ?>
        <div class="pesanan-card">
          <div class="pesanan-status">
            Status: 
            <b class="status-<?= htmlspecialchars($pesanan['status']) ?>">
              <?= ucfirst(htmlspecialchars($pesanan['status'])) ?>
            </b>
            <?php if ($pesanan['status'] == 'ditolak' && !empty($pesanan['alasan'])): ?>
              <div class="pesanan-alasan">Alasan: <?= htmlspecialchars($pesanan['alasan']) ?></div>
            <?php endif; ?>
          </div>

          <div class="pesanan-head">
              <span class="pesanan-tanggal"><?= date('d-m-Y H:i', strtotime($pesanan['tanggal'])) ?></span>
          </div>
          <div class="pesanan-info">
              <div><b><?= htmlspecialchars($pesanan['nama']) ?></b> <span class="pesanan-kelas"><?= htmlspecialchars($pesanan['kelas']) ?></span></div>
              <div class="pesanan-telp"><?= htmlspecialchars($pesanan['telepon']) ?></div>
              <div class="pesanan-lokasi">
                <?= $pesanan['lokasi']=='dalam_sekolah'?'Dalam Sekolah':'Luar Sekolah' ?> 
                &bull; 
                <?= $pesanan['lokasi']=='dalam_sekolah' ? htmlspecialchars($pesanan['sekolah_dalam']) : htmlspecialchars($pesanan['sekolah_luar']) ?>
              </div>
              <?php if ($pesanan['catatan']): ?>
              <div class="pesanan-catatan"><i><?= htmlspecialchars($pesanan['catatan']) ?></i></div>
              <?php endif; ?>
              <div class="pesanan-pay">Pembayaran: <b><?= htmlspecialchars($pesanan['pembayaran']) ?></b></div>
          </div>
          <div>
              <strong style="color:#bf792b;">Menu:</strong>
              <ul class="menu-list">
              <?php foreach ($menus as $menu): ?>
                  <li>
                  <img src="<?= htmlspecialchars(getMenuImg($menu['menu'])) ?>" class="menu-icon" alt="">
                  <?= htmlspecialchars(ucwords($menu['menu'])) ?>
                  <span class="menu-jumlah">x<?= $menu['jumlah'] ?></span>
                  </li>
              <?php endforeach; ?>
              </ul>
              <div class="total-items">Total: <span><?= $total_item ?></span> item</div>
          </div>

<div class="pesanan-action">
  <?php if ($pesanan['status'] === 'menunggu'): ?>
      <a href="edit_pesanan.php?id=<?= $pesanan['id'] ?>" class="btn-edit">Edit</a>
      <a href="hapus_pesanan.php?id=<?= $pesanan['id'] ?>" class="btn-hapus">Hapus</a>
  <?php elseif (in_array($pesanan['status'], ['selesai','ditolak'])): ?>
      <a href="index.php" class="btn-beli-ulang">Beli Ulang</a>
  <?php else: ?>
  <?php endif; ?>
</div>
</div> <!-- tutup .pesanan-card -->
<?php endwhile; ?>  <!-- penutup while -->
<?php endif; ?>
</div> <!-- tutup .riwayat-pesanan-container -->

<div class="logout-box">
  <a href="logout.php" class="btn-logout" id="logout-btn">Logout</a>
</div>
</section>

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
// tombol hapus pesanan
document.querySelectorAll('.btn-hapus').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    let href = this.getAttribute('href');
    Swal.fire({
      title: 'Yakin hapus pesanan ini?',
      text: "Pesanan ini akan dihapus!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = href;
      }
    });
  });
});

// tombol logout
document.getElementById('logout-btn').addEventListener('click', function(e) {
  e.preventDefault();
  let href = this.getAttribute('href');
  Swal.fire({
    title: 'Logout?',
    text: "Anda yakin ingin keluar?",
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, logout',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = href;
    }
  });
});

// simpan perubahan (modal setting)
document.querySelector('.form-setting').addEventListener('submit', function(e) {
  e.preventDefault();
  let form = this;
  Swal.fire({
    title: 'Simpan Perubahan?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, simpan',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      form.submit();
    }
  });
});
</script>

<script src="script.js"></script>
</body>
</html>
