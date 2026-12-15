<?php
session_start();
include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Acara tidak ditemukan.");
}

$id = (int) $_GET['id'];

$query = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$acara = mysqli_fetch_assoc($result);

if (!$acara) {
    die("Acara tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Acara - EVENTARA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="admin-container detail-acara">

    <div class="detail-poster">
        <?php if (!empty($acara['gambar'])): ?>
            <img src="<?php echo htmlspecialchars($acara['gambar']); ?>" alt="Poster acara">
        <?php endif; ?>
    </div>

    <div class="detail-info">
        <h2><?php echo htmlspecialchars($acara['nama_acara']); ?></h2>
        <p><strong>Kategori:</strong> <?php echo htmlspecialchars($acara['kategori']); ?></p>
        <p><strong>Lokasi:</strong> <?php echo htmlspecialchars($acara['lokasi']); ?></p>
        <p><strong>Tanggal:</strong> <?php echo date('d F Y', strtotime($acara['tanggal'])); ?></p>
        <p class="detail-harga">
            Rp<?php echo number_format($acara['harga'], 0, ',', '.'); ?>
        </p>
        <p><strong>Deskripsi:</strong><br>
            <?php echo nl2br(htmlspecialchars($acara['deskripsi'])); ?>
        </p>
        <div class="detail-tombol">
            <a href="pesan_tiket.php?id=<?php echo $id; ?>">Pesan Tiket Sekarang</a>
            <a href="index.php">Kembali ke Beranda</a>
        </div>
    </div>

</div>

</body>
</html>