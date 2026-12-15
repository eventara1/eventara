<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Pesanan tidak ditemukan.");
}

$order_id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "
    SELECT orders.*, events.nama_acara
    FROM orders
    JOIN events ON orders.event_id = events.id
    WHERE orders.id = ? AND orders.user_id = ?
");

mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($pesanan['status'] === 'Dibayar') {
        $pesan = "Pesanan ini sudah dibayar.";
    } else {
        $metode = "Simulasi";
        $jumlah = (int) $pesanan['total_harga'];
        $status = "Berhasil";

        $insert = mysqli_prepare($conn, "
            INSERT INTO payments (order_id, metode, jumlah, status, tanggal_bayar)
            VALUES (?, ?, ?, ?, NOW())
        ");if (!$insert) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

        if (!$insert) {
    die("Error database: " . mysqli_error($conn));
}
        mysqli_stmt_bind_param(
            $insert, "isis",
            $order_id, $metode, $jumlah, $status
        );

        if (mysqli_stmt_execute($insert)) {
            $update = mysqli_prepare(
                $conn,
                "UPDATE orders SET status = 'Dibayar' WHERE id = ?"
            );
            mysqli_stmt_bind_param($update, "i", $order_id);
            mysqli_stmt_execute($update);

            $pesan = "Pembayaran simulasi berhasil!";
            $pesanan['status'] = 'Dibayar';
        } else {
            $pesan = "Pembayaran gagal diproses.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - EVENTARA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<<div class="payment-container">
    <h2>Pembayaran Tiket</h2>

    <h3><?php echo htmlspecialchars($pesanan['nama_acara']); ?></h3>

    <p>Jumlah tiket:
        <?php echo (int) $pesanan['jumlah_tiket']; ?>
    </p>

    <p>Total pembayaran:
        Rp<?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?>
    </p>

    <p>Metode: Simulasi</p>

    <p><?php echo htmlspecialchars($pesan); ?></p>

    <?php if ($pesanan['status'] !== 'Dibayar'): ?>
        <form method="POST">
            <button type="submit">
                Konfirmasi Pembayaran Simulasi
            </button>
        </form>
    <?php endif; ?>

    <p><a href="index.php">Kembali ke Beranda</a></p>
</div>

</body>
</html>