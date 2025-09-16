<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password_plain = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi panjang password
    if (strlen($password_plain) < 8) {
        echo "<script>alert('Password minimal 8 karakter!'); window.history.back();</script>";
        exit();
    }

    // Validasi konfirmasi password
    if ($password_plain !== $confirm_password) {
        echo "<script>alert('Konfirmasi password tidak sama!'); window.history.back();</script>";
        exit();
    }

    $password = password_hash($password_plain, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role) VALUES (?,?,?,?)";
    $role = 'user';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $password, $role);

    if ($stmt->execute()) {
        $new_user_id = $stmt->insert_id;

        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/style2.css">
  <link rel="stylesheet" href="style/register.css">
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

<div class="register-container">
  <div class="register-box">
    <h2>Register</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Nama" required>
      <input type="email" name="email" placeholder="Email" required>

      <!-- Password dengan icon mata -->
      <div class="password-wrapper">
        <input type="password" name="password" id="password" placeholder="Password (min. 8 karakter)" minlength="8" required>
        <i class="fa fa-eye" id="togglePassword"></i>
      </div>

      <!-- Konfirmasi Password -->
      <div class="password-wrapper">
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Konfirmasi Password" minlength="8" required>
        <i class="fa fa-eye" id="toggleConfirm"></i>
      </div><br>

      <button type="submit">Register</button>
      <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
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
  // Toggle password utama
  const togglePassword = document.querySelector("#togglePassword");
  const passwordInput = document.querySelector("#password");
  togglePassword.addEventListener("click", function () {
    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });

  // Toggle konfirmasi password
  const toggleConfirm = document.querySelector("#toggleConfirm");
  const confirmInput = document.querySelector("#confirm_password");
  toggleConfirm.addEventListener("click", function () {
    const type = confirmInput.getAttribute("type") === "password" ? "text" : "password";
    confirmInput.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });
</script>
</body>
</html>
