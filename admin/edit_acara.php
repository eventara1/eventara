<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: acara.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

$stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$acara = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$acara) {
    die("Acara tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_acara']);
    $kategori = trim($_POST['kategori']);
    $lokasi = trim($_POST['lokasi']);
    $tanggal = $_POST['tanggal'];
    $harga = (int) $_POST['harga'];
    $gambar = trim($_POST['gambar']);
    $deskripsi = trim($_POST['deskripsi']);

    $sql = "UPDATE events SET nama_acara=?, kategori=?, lokasi=?,
            tanggal=?, harga=?, gambar=?, deskripsi=? WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt, "ssssdssi",
        $nama, $kategori, $lokasi, $tanggal,
        $harga, $gambar, $deskripsi, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: acara.php");
        exit;
    } else {
        $pesan = "Gagal memperbarui acara.";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Acara - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h2>Edit Acara</h2>

    <p><?php echo htmlspecialchars($pesan); ?></p>

    <form method="POST">
        <input type="text" name="nama_acara"
        value="<?php echo htmlspecialchars($acara['nama_acara']); ?>" required>

        <input type="text" name="kategori"
        value="<?php echo htmlspecialchars($acara['kategori']); ?>" required>

        <input type="text" name="lokasi"
        value="<?php echo htmlspecialchars($acara['lokasi']); ?>" required>

        <input type="date" name="tanggal"
        value="<?php echo htmlspecialchars($acara['tanggal']); ?>" required>

        <input type="number" name="harga"
        value="<?php echo htmlspecialchars($acara['harga']); ?>" required>

        <input type="text" name="gambar"
        value="<?php echo htmlspecialchars($acara['gambar'] ?? ''); ?>"
        placeholder="Nama file gambar">

        <textarea name="deskripsi"><?php echo htmlspecialchars($acara['deskripsi'] ?? ''); ?></textarea>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>

    <a href="acara.php">Kembali</a>
</div>

</body>
</html>