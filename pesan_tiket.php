<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Acara tidak ditemukan.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$acara = mysqli_fetch_assoc($result);

if (!$acara) {
    die("Acara tidak ditemukan.");
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jumlah = filter_input(INPUT_POST, 'jumlah_tiket', FILTER_VALIDATE_INT);

    if ($jumlah === false || $jumlah === null || $jumlah < 1 || $jumlah > 10) {
        $pesan = "Jumlah tiket harus 1 sampai 10.";
    } else {
        $total = $acara['harga'] * $jumlah;
        $user_id = $_SESSION['user_id'];

        $insert = mysqli_prepare(
            $conn,
            "INSERT INTO orders (user_id, event_id, jumlah_tiket, total_harga, status, tanggal_pesan)
             VALUES (?, ?, ?, ?, 'menunggu', NOW())"
        );

        mysqli_stmt_bind_param($insert, "iiii", $user_id, $id, $jumlah, $total);

        if (mysqli_stmt_execute($insert)) {
            header("Location: pembayaran.php?id=" . mysqli_insert_id($conn));
            exit;
        } else {
            $pesan = "Pesanan gagal disimpan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - EVENTARA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="booking-container">
    <h2>Pesan Tiket</h2>

    <h3><?php echo htmlspecialchars($acara['nama_acara']); ?></h3>

    <p>Lokasi: <?php echo htmlspecialchars($acara['lokasi']); ?></p>

    <p>Harga tiket:
        Rp<?php echo number_format($acara['harga'], 0, ',', '.'); ?>
    </p>

    <?php if ($pesan !== ""): ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Jumlah Tiket</label>
        <input type="number" name="jumlah_tiket"
               min="1" max="10" value="1" required>

        <button type="submit">Pesan Sekarang</button>
    </form>

    <p><a href="detail_acara.php?id=<?php echo $id; ?>">
        Kembali ke Detail Acara
    </a></p>
</div>

</body>
</html>