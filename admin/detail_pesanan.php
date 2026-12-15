<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: pesanan.php");
    exit;
}

$query = "SELECT orders.*, users.nama, users.email, users.no_hp,
          events.nama_acara, events.tanggal, events.lokasi, events.harga
          FROM orders
          JOIN users ON orders.user_id = users.id
          JOIN events ON orders.event_id = events.id
          WHERE orders.id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

if (!$pesanan) {
    echo "Pesanan tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h1>Detail Pesanan</h1>

    <div class="admin-content">
        <h2>Informasi Pemesan</h2>
        <p>Nama: <?php echo htmlspecialchars($pesanan['nama']); ?></p>
        <p>Email: <?php echo htmlspecialchars($pesanan['email']); ?></p>
        <p>No. HP: <?php echo htmlspecialchars($pesanan['no_hp']); ?></p>

        <hr>

        <h2>Informasi Acara</h2>
        <p>Nama Acara: <?php echo htmlspecialchars($pesanan['nama_acara']); ?></p>
        <p>Tanggal: <?php echo htmlspecialchars($pesanan['tanggal']); ?></p>
        <p>Lokasi: <?php echo htmlspecialchars($pesanan['lokasi']); ?></p>

        <hr>

        <h2>Informasi Transaksi</h2>
        <p>Jumlah Tiket: <?php echo $pesanan['jumlah_tiket']; ?></p>
        <p>Total Harga: Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></p>
        <p>Status: <?php echo htmlspecialchars($pesanan['status']); ?></p>
        <p>Tanggal Pesan: <?php echo htmlspecialchars($pesanan['tanggal_pesan']); ?></p>
    </div>

    <br>
    <a href="pesanan.php">Kembali ke Data Pesanan</a>
</div>

</body>
</html>