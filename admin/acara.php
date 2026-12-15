<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";

// Proses tambah acara
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_acara']);
    $kategori = trim($_POST['kategori']);
    $lokasi = trim($_POST['lokasi']);
    $tanggal = $_POST['tanggal'];
    $harga = $_POST['harga'];
   $gambar = "";

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['gambar'];

    if ($file['error'] === UPLOAD_ERR_OK && $file['size'] <= 3145728) {
        $mime = mime_content_type($file['tmp_name']);

        $format = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (isset($format[$mime])) {
            $namaFile = bin2hex(random_bytes(8)) . '.' . $format[$mime];

            if (move_uploaded_file($file['tmp_name'], '../uploads/' . $namaFile)) {
                $gambar = 'uploads/' . $namaFile;
            } else {
                $pesan = "Gagal menyimpan poster.";
            }
        } else {
            $pesan = "Format poster harus JPG, PNG, atau WEBP.";
        }
    } else {
        $pesan = "Upload gagal atau ukuran gambar lebih dari 3 MB.";
    }
}
    $deskripsi = trim($_POST['deskripsi']);

    if ($nama !== "" && $kategori !== "" && $lokasi !== "" && $tanggal !== "" && $harga !== "") {
        $query = "INSERT INTO events
        (nama_acara, kategori, lokasi, tanggal, harga, gambar, deskripsi)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param(
            $stmt, "ssssdss",
            $nama, $kategori, $lokasi, $tanggal, $harga, $gambar, $deskripsi
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Acara berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menambahkan acara.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Mohon lengkapi semua kolom wajib.";
    }
}

// Ambil daftar acara
$result = mysqli_query($conn, "SELECT * FROM events ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Acara - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h2>Kelola Acara EVENTARA</h2>

    <p>Tambah dan lihat daftar acara konser.</p>

    <a href="index.php">Kembali ke Dashboard</a>

    <hr>

    <h3>Tambah Acara Baru</h3>

    <?php if ($pesan != ""): ?>
        <p><?php echo htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nama_acara" placeholder="Nama Acara" required>

        <input type="text" name="kategori" placeholder="Kategori Acara" required>

        <input type="text" name="lokasi" placeholder="Lokasi Acara" required>

        <label>Tanggal Acara</label>
        <input type="date" name="tanggal" required>

        <input type="number" name="harga" placeholder="Harga Tiket" min="0" required>

       <label>Pilih Poster Acara</label>
       <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">

        <textarea name="deskripsi" placeholder="Deskripsi Acara"></textarea>

        <button type="submit" name="tambah">Tambah Acara</button>
    </form>

    <hr>

    <h3>Daftar Acara</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Acara</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Tanggal</th>
            <th>Harga</th>
            <th>aksi</th>

        </tr>

        <?php $no = 1; ?>
        <?php while ($acara = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($acara['nama_acara']); ?></td>
            <td><?php echo htmlspecialchars($acara['kategori']); ?></td>
            <td><?php echo htmlspecialchars($acara['lokasi']); ?></td>
            <td><?php echo htmlspecialchars($acara['tanggal']); ?></td>
            <td>Rp<?php echo number_format($acara['harga'], 0, ',', '.'); ?></td>
           <td>
    <a href="edit_acara.php?id=<?php echo $acara['id']; ?>">Edit</a>

    <a href="hapus_acara.php?id=<?php echo $acara['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus acara ini?')">
       Hapus
    </a>
</td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>