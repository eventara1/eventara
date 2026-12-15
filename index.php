<?php
session_start();
include 'koneksi.php';

$result_acara = mysqli_query($conn, "SELECT * FROM events ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVENTARA - Tiket Konser</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- NAVBAR EVENTARA -->
    <nav class="navbar">
        <div class="logo">EVENT<span>ARA.</span></div>

        <div class="menu">
            <a href="index.php">Beranda</a>
            <a href="#acara">Daftar Acara</a>
            <a href="#tentang">Tentang Kami</a>
        </div>

       <div class="tombol-akun">
    <?php if (isset($_SESSION['user_id'])): ?>

        <span>Halo, <?= htmlspecialchars($_SESSION['nama']); ?></span>
        <a href="riwayat.php">Riwayat Pesanan</a>
        <a href="logout.php" class="masuk">Keluar</a>

    <?php else: ?>

        <a href="auth/login.php" class="masuk">Masuk</a>
        <a href="auth/register.php" class="daftar">Daftar</a>

    <?php endif; ?>
</div>
    </nav>
    <!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="label">PLATFORM TIKET EVENT</span>

        <h1>
            Temukan Acara.<br>
            <span>Ciptakan Kenangan.</span>
        </h1>

        <p>
            Temukan berbagai konser dan acara menarik
            di Indonesia. Pesan tiket favoritmu dengan
            mudah dan praktis melalui EVENTARA.
        </p>

        <a href="#acara" class="tombol-utama">
            Jelajahi Acara →
        </a>

    </div>

</section>
<!-- #DAFTAR ACARA -->
<section class="acara" id="acara">

    <div class="judul-acara">
        <span>JELAJAHI HIBURAN</span>
        <h2>Acara Populer</h2>
        <p>Temukan acara menarik dan pesan tiket favoritmu.</p>
    </div>

    <div class="daftar-kartu">

        <?php while ($acara = mysqli_fetch_assoc($result_acara)) { ?>
    <div class="kartu-acara">

       <?php if (!empty($acara['gambar'])) { ?>
        <img src="<?php echo htmlspecialchars($acara['gambar']); ?>"
         alt="<?php echo htmlspecialchars($acara['nama_acara']); ?>">
        <?php } else { ?>
    <div class="poster-kosong"></div>
        <?php } ?>
 
        <div class="isi-kartu">
            <span class="kategori">
                <?php echo htmlspecialchars($acara['kategori']); ?>
            </span>

            <h3><?php echo htmlspecialchars($acara['nama_acara']); ?></h3>

            <p>📍 <?php echo htmlspecialchars($acara['lokasi']); ?></p>

            <p>📅 <?php echo date('d F Y', strtotime($acara['tanggal'])); ?></p>

            <div class="harga">
                <span>
                    Mulai Rp<?php echo number_format($acara['harga'], 0, ',', '.'); ?>
                </span>
               <a href="detail_acara.php?id=<?php echo $acara['id']; ?>">Lihat Detail</a>
            </div>
        </div>

    </div>
<?php } ?>

    </div>

</section>
</body>
</html> 