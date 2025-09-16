<?php
session_start();
include "koneksi.php";

// Fungsi ambil stok
function getStok($conn, $namaMenu) {
    $sql = "SELECT stok FROM menu WHERE LOWER(nama) = LOWER(?) LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $namaMenu);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['stok'] ?? 0;
}

// Ambil stok tiap menu
$stokMilkTea = getStok($conn, 'Milk Tea');
$stokSalad   = getStok($conn, 'Salad');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CupNJoy</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style/style.css">
  <link rel="stylesheet" href="style/menu.css">
  <link rel="stylesheet" href="style/hero.section.css">
  <link rel="stylesheet" href="style/order.css">
  <link rel="stylesheet" href="style/layout.css">
  <link rel="stylesheet" href="style/footer.css">
  <link rel="stylesheet" href="style/rules.css">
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
  <span>CupNJoy.</span>
</div>
  <div class="hamburger" id="hamburger">☰</div>
  <nav id="nav-menu">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#menu">Daftar Menu</a></li>
      <li><a href="#pesan">Pesan</a></li>

    <?php if (isset($_SESSION['user_id'])): ?>
  <li><a href="profil.php">Profil</a></li>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
      <li><a href="admin_dashboard.php">Dashboard Admin</a></li>
  <?php endif; ?>

<?php else: ?>
  <li><a href="login.php">Masuk/Daftar</a></li>
<?php endif; ?>


    </ul>
  </nav>
</header>

<!-- lanjut kontenmu -->


  <!-- HERO SECTION -->
  <section id="home" class="hero">
    <div class="overlay"></div>
    <div class="content">
      <h2><span>HALLO FOODES</span>👋</h2>
      <h1>NIKMATI SETIAP <span>MOMEN</span> LEZAT</h1>
      <p>Lelah? Tenangkan dengan Milk Tea.   <br>Ingin sehat? Pilih Salad segar. <br> 
Semua ada di sini!</p>
      <div class="buttons">
        <a href="#menu" class="btn btn-primary">LIHAT MENU</a>
        <a href="#pesan" class="btn btn-secondary">PESAN SEKARANG</a>
      </div>
    </div>
  </section>

  <!-- MENU SECTION -->
  <section id="menu" class="menu">
    <h2>Menu Kami</h2>
    <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
    <div class="food-icon">🤩</div><div class="food-icon">🤤</div><div class="food-icon">😋</div>

    <div class="menu-items">
      <!-- Card 1 -->
      <div class="menu-card">
        <img src="milk_tea.png" alt="Milk Tea">
        <div class="menu-info">
          <div class="menu-title">MILK TEA</div>
          <div class="menu-price">Rp 7.000</div>
        </div>
        <div class="menu-desc">
          Rasakan Perpaduan Teh dan Susu yang Bikin Nagih.
        </div>
      </div>

      <div class="menu-card">
        <img src="WhatsApp Image 2025-08-27 at 20.47.57_e0bbddbd.jpg" alt="Salad">
        <div class="menu-info">
          <div class="menu-title">SALAD</div>
          <div class="menu-price">Rp 10.000</div>
        </div>
        <div class="menu-desc">
          Salad segar dengan saus spesial untuk menemani harimu.
        </div>
      </div>
    </div>
  </section>

  <!-- RULES SECTION -->
  <section class="rules-section">
    <h2>PERHATIAN SEBELUM MEMESAN</h2>
    <p>Silakan baca aturan berikut sebelum melanjutkan ke pemesanan agar proses berjalan lancar.</p>

    <button class="toggle-btn" onclick="toggleRules()">Lihat Rules Pemesanan ▼</button>

    <div class="rules-content" id="rules-content">
      <h3>Rules Pemesanan</h3>
          <ul>
          <li>Isi data pesanan dengan lengkap dan benar.</li>
          <li>Metode pembayaran hanya tersedia COD (Cash on Delivery).</li>
          <li>Pastikan nomor telepon aktif agar admin dapat menghubungi Anda.</li>
          <li>Barang harus diterima sesuai alamat yang telah diisi.</li>
          <li>Siapkan uang pas saat admin datang untuk mempercepat proses pembayaran.</li>
          <li>Gunakan tombol "Edit Pesanan" untuk mengubah data sebelum konfirmasi.</li>
          <li>Gunakan tombol "Hapus Pesanan" jika ingin membatalkan sebelum konfirmasi.</li>
          <li>Periksa pesanan sebelum membayar, pastikan jumlah dan menu sesuai.</li>
          <li>Waktu pengantaran: dalam sekolah diantar saat jam istirahat; luar sekolah menyesuaikan jadwal admin.</li>
          <li>Komunikasi via WhatsApp untuk semua perubahan atau pertanyaan terkait pesanan.</li>
          <li>Pastikan alamat jelas dan dapat diakses admin saat pengantaran.</li>
          <li>Anda dapat melihat status pesanan di profil anda.</li>
      </ul>
      <div class="form-group">
        <label>
          <input type="checkbox" id="agree-rules">
          Saya sudah membaca dan menyetujui rules pemesanan.
        </label>
      </div>
    </div>
  </section>

<!-- PESAN SECTION -->

<section id="pesan" class="section">
  <div class="form-wrapper">
    <h2>PEMESANAN</h2>
    <p class="form-desc">
      <?php if (!isset($_SESSION['user_id'])): ?>
        Anda harus <a href="login.php">login</a> terlebih dahulu untuk memesan.
      <?php else: ?>
        Isi data berikut untuk memesannya.
      <?php endif; ?>
    </p>

    <?php if (isset($_SESSION['user_id'])): ?>
      <!-- Form hanya tampil jika sudah login -->
      <form method="POST" class="order-form" action="submit_order.php">
        <!-- Data Pembeli -->
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly required>
        </div>

        <!-- Lokasi -->
        <div class="form-group">
          <label>Lokasi Pembeli</label>
          <div class="radio-group">
            <label class="radio-inline">
              <input type="radio" name="lokasi" value="dalam_sekolah" checked onclick="toggleLokasi()" required> Dalam Sekolah
            </label>
            <label class="radio-inline">
              <input type="radio" name="lokasi" value="luar_sekolah" onclick="toggleLokasi()" required> Luar Sekolah
            </label>
          </div>
        </div>

        <div class="form-group" id="input-kelas">
          <label>Kelas / Tempat COD</label>
          <input type="text" name="kelas" placeholder="Contoh: XII RPL 1 / Kantin" required>
        </div>

        <div class="form-group" id="input-sekolah-dalam">
          <label>Pilih Sekolah</label>
          <select name="sekolah_dalam" required>
            <option value="SMK FATAHILLAH">SMK FATAHILLAH</option>
          </select>
        </div>

        <div class="form-group" id="input-sekolah-luar" style="display:none;">
          <label>Nama Sekolah / Alamat Lengkap</label>
          <input type="text" name="sekolah_luar" required>
        </div>

        <div class="form-group">
          <label>Nomor WhatsApp</label>
          <input
            type="tel"
            name="telepon"
            required
            placeholder="Contoh: 084380782930"
            pattern="^08[0-9]{8,12}$"
            title="Masukkan nomor WhatsApp diawali 08 dan hanya angka, contoh: 084380782930"
          >
        </div>
<div class="form-group">
  <label>Pilih Menu</label>
  
  <div class="menu-options">
    <div class="menu-item">
      <img src="milk_tea.png" alt="Milk Tea">
      <span class="menu-name">Milk Tea</span>
      <div class="qty-box">
        <button type="button" class="qty-btn minus">-</button>
        <input type="number" name="menu[Milk Tea][jumlah]" value="0" min="0" max="<?= $stokMilkTea ?>" readonly>
        <button type="button" class="qty-btn plus">+</button>
      </div>
      <p class="stok">Stok tersedia: <?= $stokMilkTea ?></p>
    </div>

    <div class="menu-item">
      <img src="WhatsApp Image 2025-08-27 at 20.47.57_e0bbddbd.jpg" alt="Salad">
      <span class="menu-name">Salad</span>
      <div class="qty-box">
        <button type="button" class="qty-btn minus">-</button>
        <input type="number" name="menu[Salad][jumlah]" value="0" min="0" max="<?= $stokSalad ?>" readonly>
        <button type="button" class="qty-btn plus">+</button>
      </div>
      <p class="stok">Stok tersedia: <?= $stokSalad ?></p>
    </div>
  </div>
</div>

        <div class="form-group half">
          <label>Catatan</label>
          <input type="text" name="catatan" placeholder="Opsional">
        </div>

        <input type="hidden" name="pembayaran" value="COD" required>
        <button type="submit" class="btn-submit">Pesan Sekarang</button>
      </form>
    <?php endif; ?>
  </div>
</section>

  <!-- LOKASI SECTION -->
  <section id="lokasi" class="lokasi-section">
    <h2>Lokasi Kami</h2>
    <p class="alamat-title">Kunjungi langsung ke tempat kami di bawah ini:</p>

    <div class="lokasi-wrapper">
      <div class="alamat">
        <h3>Alamat</h3>
        <p>SMK Fatahillaah<br>Jl. Raya Cileungsi, Cileungsi, Bogor, Jawa Barat</p>
        <p><strong>Telepon:</strong> 0858-7098-0309</p>
      </div>
      <div class="maps">
     <iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2723.7013369237006!2d107.0380872211445!3d-6.424297343264648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69965ac34c0f21%3A0xef519b4f14cf74e4!2sSMK%20Fatahillah%20Cileungsi!5e0!3m2!1sen!2sid!4v1627121844980!5m2!1sen!2sid"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>


      </div>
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
  <script src="script.js"></script>
</body>
</html>
