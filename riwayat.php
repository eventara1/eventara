<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT orders.*, events.nama_acara, events.tanggal, events.lokasi
          FROM orders
          JOIN events ON orders.event_id = events.id
          WHERE orders.user_id = ?
          ORDER BY orders.id DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan - EVENTARA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Riwayat Pesanan Saya</h2>

<a href="index.php">Kembali ke Beranda</a>

<?php if (mysqli_num_rows($result) > 0): ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Nama Acara</th>
            <th>Tanggal Acara</th>
            <th>Lokasi</th>
            <th>Jumlah Tiket</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Tanggal Pesan</th>
        </tr>

        <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($pesanan['nama_acara']); ?></td>
            <td><?php echo htmlspecialchars($pesanan['tanggal']); ?></td>
            <td><?php echo htmlspecialchars($pesanan['lokasi']); ?></td>
            <td><?php echo $pesanan['jumlah_tiket']; ?></td>
            <td>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($pesanan['status']); ?></td>
            <td><?php echo htmlspecialchars($pesanan['tanggal_pesan']); ?></td>

        </tr>
        <?php endwhile; ?>

    </table>

<?php else: ?>

    <p>Belum ada pesanan tiket.</p>

<?php endif; ?>

</body>
</html>