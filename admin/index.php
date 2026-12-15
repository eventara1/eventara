<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$total_acara = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM events")
)['total'];

$total_pengguna = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'")
)['total'];

$total_pesanan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h1>Dashboard Admin EVENTARA</h1>
    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
    <?php
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$total_acara = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM events")
)['total'];

$total_pengguna = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'")
)['total'];

$total_pesanan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];
?>

    <div class="admin-menu">
        <a href="index.php">Dashboard</a>
        <a href="acara.php">Kelola Acara</a>
        <a href="pesanan.php">Data Pesanan</a>
        <a href="pengguna.php">Data Pengguna</a>
        <a href="../logout.php">Keluar</a>
    </div>
     <div class="admin-statistik">

    <div class="statistik-card">
        <h3>Jumlah Acara</h3>
        <p><?php echo $total_acara; ?></p>
    </div>

    <div class="statistik-card">
        <h3>Jumlah Pengguna</h3>
        <p><?php echo $total_pengguna; ?></p>
    </div>

    <div class="statistik-card">
        <h3>Total Pesanan</h3>
        <p><?php echo $total_pesanan; ?></p>
    </div>

</div>
    <div class="admin-content">
        <h2>Selamat Datang di Panel Admin</h2>
        <p>Kelola acara dan pantau pemesanan tiket melalui dashboard EVENTARA.</p>
    </div>
</div>

</body>
</html>