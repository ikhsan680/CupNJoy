<?php
session_start();
include "koneksi.php";

// Jika sudah login, langsung arahkan sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // cek password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];

            // redirect sesuai role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/login.css">
  <link rel="stylesheet" href="style/style2.css">
  <link rel="stylesheet" href="style/footer.css">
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

<div class="login-container">
  <div class="login-box">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
      <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>

      <!-- password dengan tombol mata -->
      <div class="password-wrapper">
        <input type="password" id="password" name="password" placeholder="Password" required>
        <i class="fa-solid fa-eye" id="togglePassword"></i>
      </div>

      <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
  </div>
</div>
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
  const togglePassword = document.getElementById("togglePassword");
  const password = document.getElementById("password");

  togglePassword.addEventListener("click", function () {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);

    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
  });
</script>

</body>
</html>
