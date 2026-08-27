<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['driver_id'])) {
    header("Location: index.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM orderan ORDER BY id DESC");
if (!$query) {
    die("Data order tidak dapat ditampilkan: " . htmlspecialchars(mysqli_error($koneksi)));
}

$orders = [];
$tersedia = 0;
$diterima = 0;
while ($order = mysqli_fetch_assoc($query)) {
    $orders[] = $order;
    if ($order['status'] === 'tersedia') {
        $tersedia++;
    } else {
        $diterima++;
    }
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NAIK O | Dashboard Driver</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="dashboard.php"><span class="brand-mark">N</span><span>NAIK <b>O</b></span></a>
    <nav class="main-nav" aria-label="Navigasi utama">
        <a class="nav-link active" href="dashboard.php">Dashboard</a>
        <a class="nav-link" href="order_tersedia.php">Order tersedia</a>
        <a class="nav-link" href="riwayat.php">Riwayat</a>
        <a class="nav-link" href="profil.php">Profil</a>
    </nav>
    <div class="topbar-actions">
        <span class="driver-chip"><span class="online-dot"></span><?= e($_SESSION['nama']) ?></span>
        <a class="logout-link" href="logout.php">Keluar</a>
    </div>
</header>
<main class="container">
    <section class="welcome-row">
        <div><p class="eyebrow">PANEL DRIVER</p><h1>Selamat datang, <?= e($_SESSION['nama']) ?></h1><p class="subheading">Kelola order perjalanan dengan cepat dan teratur.</p></div>
        <div class="online-badge"><span class="online-dot"></span> Driver online</div>
    </section>
    <?php if ($pesan) { ?><div class="alert-success"><?= e($pesan) ?></div><?php } ?>
    <section class="stats-grid" aria-label="Ringkasan order">
        <div class="stat-card stat-highlight"><span class="stat-label">Order tersedia</span><strong><?= $tersedia ?></strong><small>Siap diambil sekarang</small></div>
        <div class="stat-card"><span class="stat-label">Order diterima</span><strong><?= $diterima ?></strong><small>Sudah Anda ambil</small></div>
        <div class="stat-card"><span class="stat-label">Total order</span><strong><?= count($orders) ?></strong><small>Semua aktivitas order</small></div>
    </section>
    <section class="content-grid">
        <div class="panel form-panel">
            <div class="panel-heading"><div><p class="eyebrow">ORDER BARU</p><h2>Tambah order</h2></div><span class="plus-icon">+</span></div>
            <p class="panel-intro">Masukkan detail perjalanan pelanggan untuk menambah order baru.</p>
            <form method="POST" action="tambah_order.php">
                <label>Nama pelanggan<input type="text" name="nama_pelanggan" placeholder="Contoh: Andi" maxlength="100" required></label>
                <label>Lokasi penjemputan<input type="text" name="jemput" placeholder="Contoh: Alun-Alun Kota" maxlength="255" required></label>
                <label>Tujuan perjalanan<input type="text" name="tujuan" placeholder="Contoh: Terminal Kota" maxlength="255" required></label>
                <label>Harga perjalanan<div class="price-input"><span>Rp</span><input type="number" name="harga" placeholder="15000" min="1" max="2147483647" required></div></label>
                <button class="primary-button" type="submit">Tambah order <span>→</span></button>
            </form>
        </div>
        <div class="orders-panel">
            <div class="panel-heading orders-heading"><div><p class="eyebrow">AKTIVITAS</p><h2>Daftar order</h2></div><span class="order-count"><?= count($orders) ?> order</span></div>
            <div class="filter-tabs"><button class="filter-tab active" data-filter="all">Semua</button><button class="filter-tab" data-filter="tersedia">Tersedia <span><?= $tersedia ?></span></button><button class="filter-tab" data-filter="diterima">Diterima <span><?= $diterima ?></span></button></div>
            <div class="order-list">
            <?php if (!$orders) { ?><div class="empty-state"><span>◎</span><h3>Belum ada order</h3><p>Order baru yang Anda tambahkan akan muncul di sini.</p></div><?php } ?>
            <?php foreach ($orders as $order) { ?>
                <article class="order-card" data-status="<?= e($order['status']) ?>">
                    <div class="order-main"><div class="customer-avatar"><?= e(strtoupper(substr($order['nama_pelanggan'], 0, 1))) ?></div><div><h3><?= e($order['nama_pelanggan']) ?></h3><span class="order-id">Order #<?= e($order['id']) ?></span></div></div>
                    <div class="route"><div><span class="route-dot pickup"></span><span><?= e($order['jemput']) ?></span></div><div class="route-line"></div><div><span class="route-dot destination"></span><span><?= e($order['tujuan']) ?></span></div></div>
                    <a class="maps-distance" href="<?= e(google_maps_directions_url($order['jemput'], $order['tujuan'])) ?>" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">&#8599;</span> Lihat jarak di Google Maps</a>
                    <div class="order-footer"><strong>Rp <?= number_format($order['harga'], 0, ',', '.') ?></strong><?php if ($order['status'] === 'tersedia') { ?><form method="POST" action="terima_order.php"><input type="hidden" name="id" value="<?= e($order['id']) ?>"><button class="accept-button" type="submit">Terima order <span>→</span></button></form><?php } else { ?><span class="accepted-status">✓ Diterima</span><?php } ?></div>
                </article>
            <?php } ?>
            </div>
        </div>
    </section>
</main>
<script>
document.querySelectorAll('.filter-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
        document.querySelector('.filter-tab.active').classList.remove('active');
        tab.classList.add('active');
        document.querySelectorAll('.order-card').forEach(function (card) {
            card.hidden = tab.dataset.filter !== 'all' && tab.dataset.filter !== card.dataset.status;
        });
    });
});
</script>
</body>
</html>
