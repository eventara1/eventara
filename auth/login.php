<?php
session_start();
include '../koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_prepare($conn,
        "SELECT * FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];


        if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/index.php");
} else {
    header("Location: ../index.php");
}
exit;
    } else {
        $pesan = "Email atau password salah!";
    }

    mysqli_stmt_close($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EVENTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-container" style="display:flex; justify-content:center; align-items:center; min-height:100vh;">
    <div class="auth-box" style="width:420px; max-width:100%; padding:35px; background:#171323; border:1px solid #38265c; border-radius:16px;">

        <h2>Masuk ke EVENTARA</h2>

        <p><?php echo $pesan; ?></p>

        <form method="POST">
            <input type="email" name="email"
                   placeholder="Email" required>

            <input type="password" name="password"
                   placeholder="Password" required>

            <button type="submit" name="login">Masuk</button>
        </form>

        <p>Belum punya akun?
            <a href="register.php">Daftar di sini</a>
        </p>

    </div>
</div>

</body>
</html>