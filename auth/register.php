<?php
include '../koneksi.php';

$pesan = "";

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = mysqli_prepare($conn,
        "INSERT INTO users (nama, email, password, no_hp, role)
         VALUES (?, ?, ?, ?, 'user')"
    );

    mysqli_stmt_bind_param($query, "ssss",
        $nama, $email, $password, $no_hp
    );

    if (mysqli_stmt_execute($query)) {
        $pesan = "Registrasi berhasil!";
    } else {
        $pesan = "Registrasi gagal. Email mungkin sudah digunakan.";
    }

    mysqli_stmt_close($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">

        <h2>Daftar Akun EVENTARA</h2>

        <p><?php echo $pesan; ?></p>

        <form method="POST">
            <input type="text" name="nama"
                placeholder="Nama lengkap" required>

            <input type="email" name="email"
                placeholder="Email" required>

            <input type="password" name="password"
                placeholder="Password" required>

            <input type="text" name="no_hp"
                placeholder="Nomor HP" required>

            <button type="submit" name="daftar">
                Daftar
            </button>
        </form>

        <p>Sudah punya akun?
            <a href="login.php">Masuk di sini</a>
        </p>

    </div>
</div>

</body>
</html>