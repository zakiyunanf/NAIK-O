<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['driver_id'])) { header("Location: index.php"); exit; }
function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
$query = mysqli_query($koneksi, "SELECT * FROM orderan WHERE status='tersedia' ORDER BY id DESC");
if (!$query) { die("Order tidak dapat ditampilkan: " . e(mysqli_error($koneksi))); }
$orders = [];
while ($order = mysqli_fetch_assoc($query)) { $orders[] = $order; }
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>NAIK O | Order Tersedia</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="dashboard.php"><span class="brand-mark">N</span><span>NAIK <b>O</b></span></a><nav class="main-nav"><a class="nav-link" href="dashboard.php">Dashboard</a><a class="nav-link active" href="order_tersedia.php">Order tersedia</a><a class="nav-link" href="riwayat.php">Riwayat</a><a class="nav-link" href="profil.php">Profil</a></nav><div class="topbar-actions"><span class="driver-chip"><span class="online-dot"></span><?= e($_SESSION['nama']) ?></span><a class="logout-link" href="logout.php">Keluar</a></div></header>
<main class="container page-content"><section class="page-title"><div><p class="eyebrow">PILIH PERJALANAN</p><h1>Order tersedia</h1><p class="subheading">Temukan perjalanan baru yang bisa Anda ambil.</p></div><span class="page-total"><?= count($orders) ?> tersedia</span></section>
<?php if ($pesan) { ?><div class="alert-success"><?= e($pesan) ?></div><?php } ?>
<div class="standalone-order-list">
<?php if (!$orders) { ?><div class="panel empty-state"><span>◎</span><h3>Belum ada order baru</h3><p>Order pelanggan akan muncul di halaman ini saat tersedia.</p></div><?php } ?>
<?php foreach ($orders as $order) { ?><article class="order-card"><div class="order-main"><div class="customer-avatar"><?= e(strtoupper(substr($order['nama_pelanggan'], 0, 1))) ?></div><div><h3><?= e($order['nama_pelanggan']) ?></h3><span class="order-id">Order #<?= e($order['id']) ?> · Siap diambil</span></div></div><div class="route"><div><span class="route-dot pickup"></span><span><?= e($order['jemput']) ?></span></div><div class="route-line"></div><div><span class="route-dot destination"></span><span><?= e($order['tujuan']) ?></span></div></div><a class="maps-distance" href="<?= e(google_maps_directions_url($order['jemput'], $order['tujuan'])) ?>" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">&#8599;</span> Lihat jarak di Google Maps</a><div class="order-footer"><strong>Rp <?= number_format($order['harga'], 0, ',', '.') ?></strong><form method="POST" action="terima_order.php"><input type="hidden" name="id" value="<?= e($order['id']) ?>"><button class="accept-button" type="submit">Terima order <span>→</span></button></form></div></article><?php } ?>
</div></main>
</body></html>
