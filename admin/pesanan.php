<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$query = "SELECT orders.*, users.nama, events.nama_acara
          FROM orders
          JOIN users ON orders.user_id = users.id
          JOIN events ON orders.event_id = events.id
          ORDER BY orders.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Data Pesanan Tiket</h2>

<a href="index.php">Kembali ke Dashboard</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Nama Pemesan</th>
        <th>Nama Acara</th>
        <th>Jumlah Tiket</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Tanggal Pesan</th>
        <th>Aksi</th>
    </tr>

    <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo htmlspecialchars($pesanan['nama']); ?></td>
        <td><?php echo htmlspecialchars($pesanan['nama_acara']); ?></td>
        <td><?php echo $pesanan['jumlah_tiket']; ?></td>
        <td>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
        <td><?php echo htmlspecialchars($pesanan['status']); ?></td>
        <td><?php echo htmlspecialchars($pesanan['tanggal_pesan']); ?></td>
        <td>
    <a href="detail_pesanan.php?id=<?php echo $pesanan['id']; ?>">
        Detail
    </a>
</td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>