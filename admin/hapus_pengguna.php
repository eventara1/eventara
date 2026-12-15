<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: pengguna.php");
    exit;
}

// Cek apakah pengguna memiliki pesanan
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM orders WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($data['total'] > 0) {
    echo "Pengguna tidak bisa dihapus karena masih memiliki riwayat pesanan.";
    echo '<br><a href="pengguna.php">Kembali</a>';
    exit;
}

// Hapus akun user, bukan admin
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND role = 'user'");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: pengguna.php");
exit;
?>