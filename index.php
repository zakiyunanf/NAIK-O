<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM driver WHERE email=? AND password=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'ss', $email, $password);
    mysqli_stmt_execute($stmt);
    $driver = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($driver) {
        $_SESSION['driver_id'] = $driver['id'];
        $_SESSION['nama'] = $driver['nama'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NAIK O | Masuk Driver</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="login-page">
    <section class="login-showcase">
        <a class="brand login-brand" href="index.php"><span class="brand-mark">N</span><span>NAIK <b>O</b></span></a>
        <div class="showcase-copy">
            <p class="eyebrow">RUANG KERJA DRIVER</p>
            <h1>Perjalanan dimulai dari sini.</h1>
            <p>Masuk untuk mengelola order, melihat rute, dan mengambil perjalanan pelanggan dengan lebih mudah.</p>
        </div>
        <div class="showcase-route"><span class="route-pin">●</span><span></span><span class="route-pin route-pin-end">◆</span><div><b>Siap jalan?</b><small>Dashboard Anda menunggu</small></div></div>
    </section>
    <section class="login-card">
        <div class="mobile-brand"><span class="brand-mark">N</span><span>NAIK <b>O</b></span></div>
        <p class="eyebrow">SELAMAT DATANG KEMBALI</p>
        <h2>Masuk ke akun Anda</h2>
        <p class="login-intro">Gunakan akun driver untuk melanjutkan aktivitas.</p>
        <?php if(isset($error)){ ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
        <form method="POST" class="login-form">
            <label>Email driver<input type="email" name="email" placeholder="nama@email.com" autocomplete="email" required></label>
            <label>Password<input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required></label>
            <button class="login-button" name="login" type="submit">Masuk ke dashboard <span>→</span></button>
        </form>
        <div class="demo"><span>Akun demo</span><strong>driver@gmail.com</strong><small>Password: 123456</small></div>
    </section>
</main>
</body>
</html>
