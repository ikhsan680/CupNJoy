<?php
session_start();
include "koneksi.php";

// Cek apakah user admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil semua pesanan
$sql = "
   SELECT p.id, p.nama, p.telepon, p.lokasi,
          p.sekolah_dalam, p.sekolah_luar,
          p.catatan, p.status, u.username, u.email
   FROM pesanan p
   JOIN users u ON p.user_id = u.id
   WHERE p.status NOT LIKE 'ditolak%' 
     AND p.status NOT LIKE 'diterima%'
   ORDER BY p.id DESC
";


$result = $conn->query($sql);
$history = $conn->query("
   SELECT p.id, p.nama, p.telepon, p.sekolah_dalam, p.sekolah_luar,
          p.lokasi, p.catatan, p.tanggal, p.waktu_selesai, p.status,
          u.username, u.email,
          GROUP_CONCAT(d.menu, ' x', d.jumlah SEPARATOR ', ') AS detail
   FROM pesanan p
   LEFT JOIN pesanan_detail d ON p.id = d.pesanan_id
   JOIN users u ON p.user_id = u.id
   WHERE p.status LIKE 'diterima%' OR p.status LIKE 'ditolak%'
   GROUP BY p.id
   ORDER BY p.waktu_selesai DESC
");


?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style/admin.css">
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
  <div class="logo">CupNJoy - Admin</div>
  <nav>
    <ul>
      <li><a href="admin_dashboard.php">Dashboard</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header>

<div class="container">
    <h2>Daftar Pesanan</h2>
    <table class="table-pesanan">
        <tr>
            <th>ID</th>
            <th>Nama Pemesan</th>
            <th>Telepon</th>
            <th>sekolah dalam</th>
            <th>sekolah luar</th>
            <th>Lokasi</th>
            <th>Catatan</th>
            <th>User</th>
            <th>Email</th>
            <th>Menu</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['telepon']) ?></td>
                <td><?= htmlspecialchars($row['sekolah_dalam']) ?></td>
                <td><?= htmlspecialchars($row['sekolah_luar']) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td><?= htmlspecialchars($row['catatan']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <ul>
                        <?php
                        $qDetail = $conn->prepare("SELECT menu, jumlah FROM pesanan_detail WHERE pesanan_id = ?");
                        $qDetail->bind_param("i", $row['id']);
                        $qDetail->execute();
                        $detailResult = $qDetail->get_result();
                        while ($d = $detailResult->fetch_assoc()):
                        ?>
                            <li><?= htmlspecialchars($d['menu']) ?> x<?= $d['jumlah'] ?></li>
                        <?php endwhile; ?>
                        <?php $qDetail->close(); ?>
                    </ul>
                </td>
                <td><span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                <td>
                    <a href="ubah_status.php?id=<?= $row['id'] ?>&status=menunggu" class="btn btn-wait">Menunggu</a>
                    <a href="ubah_status.php?id=<?= $row['id'] ?>&status=dibuat" class="btn btn-make">Dibuat</a>

                    <form action="diantar_pesanan.php" method="post" class="form-aksi">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-send">Diantar</button>
                        <input type="text" name="alasan" placeholder="Pesannya..." required>
                    </form>

                    <form action="tolak_pesanan.php" method="post" class="form-aksi">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-danger">Tolak</button>
                        <input type="text" name="alasan" placeholder="Alasan tolak..." required>
                    </form>

                    <form action="terima_pesanan.php" method="post" class="form-aksi">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-success">Terima</button>
                        <input type="text" name="alasan" placeholder="Alasan terima..." required>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">Belum ada pesanan</td></tr>
        <?php endif; ?>
    </table>
</div>

<!-- History Pembelian -->
<div class="container">
  <h2>History Pembelian</h2>
<table class="table-history">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama</th>
        <th>Telepon</th>
            <th>sekolah dalam</th>
            <th>sekolah luar</th>
            <th>Lokasi</th>
            <th>Catatan</th>
            <th>User</th>
            <th>Email</th>
      <th>Menu</th>
      <th>Status</th>
      <th>Waktu Pembelian</th>
      <th>Waktu Selesai</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $history->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['telepon']) ?></td>
                <td><?= htmlspecialchars($row['sekolah_dalam']) ?></td>
                <td><?= htmlspecialchars($row['sekolah_luar']) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td><?= htmlspecialchars($row['catatan']) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['detail']) ?></td>
      <td><?= htmlspecialchars($row['status']) ?></td>
      <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
      <td><?= $row['waktu_selesai'] ? date('d-m-Y H:i', strtotime($row['waktu_selesai'])) : '-' ?></td>
  <td class="aksi-history">
  <form action="edit_history.php" method="post" class="form-edit">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="btn btn-edit">Edit</button>
    <span class="alert-edit">* Akan mengembalikan pesanan ke daftar pesanan</span>
  </form>
</td>


    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</div>


<!-- Stok Menu -->
<h2 class="title-stok">Stok Menu</h2>
<table class="table-stok">
    <tr>
        <th>ID</th>
        <th>Nama Menu</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $qMenu = $conn->query("SELECT * FROM menu");
    while ($m = $qMenu->fetch_assoc()):
    ?>
    <tr>
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['nama']) ?></td>
        <form method="post" action="update_stok.php">
            <td>
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <input type="number" name="stok" value="<?= $m['stok'] ?>" min="0">
            </td>
            <td><button type="submit" class="btn btn-update">Update</button></td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>



</body>
</html>
