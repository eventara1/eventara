<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$query = "SELECT id, nama, email, no_hp, role
          FROM users
          WHERE nama LIKE ? OR email LIKE ?
          ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $query);
$keyword = "%$cari%";
mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h1>Data Pengguna EVENTARA</h1>

    <a href="index.php">Kembali ke Dashboard</a>
    <form method="GET" action="">
    <input
        type="text"
        name="cari"
        placeholder="Cari nama atau email pengguna..."
        value="<?php echo htmlspecialchars($cari); ?>"
    >
    <button type="submit">Cari</button>
    <a href="pengguna.php">Reset</a>
</form>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No. HP</th>
            <th>Role</th>
            <th>aksi</th>
        </tr>

        <?php $no = 1; ?>
        <?php while ($pengguna = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($pengguna['nama']); ?></td>
            <td><?php echo htmlspecialchars($pengguna['email']); ?></td>
            <td><?php echo htmlspecialchars($pengguna['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($pengguna['role']); ?></td>
            <td><?php if ($pengguna['role'] != 'admin'): ?>
        <a href="hapus_pengguna.php?id=<?php echo $pengguna['id']; ?>"
           onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
            Hapus
        </a>
    <?php else: ?>
        -
    <?php endif; ?>
</td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>