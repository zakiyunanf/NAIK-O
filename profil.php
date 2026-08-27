<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['driver_id'])) { header("Location: index.php"); exit; }
function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
$driver_id = (int) $_SESSION['driver_id'];
$stmt = mysqli_prepare($koneksi, "SELECT nama, email FROM driver WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $driver_id);
mysqli_stmt_execute($stmt);
$driver = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
$driver = $driver ?: ['nama' => $_SESSION['nama'], 'email' => '-'];
$stats = mysqli_query($koneksi, "SELECT COUNT(*) AS total, SUM(status='tersedia') AS tersedia, SUM(status='diterima') AS diterima FROM orderan");
$summary = mysqli_fetch_assoc($stats);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>NAIK O | Profil Driver</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="dashboard.php"><span class="brand-mark">N</span><span>NAIK <b>O</b></span></a><nav class="main-nav"><a class="nav-link" href="dashboard.php">Dashboard</a><a class="nav-link" href="order_tersedia.php">Order tersedia</a><a class="nav-link" href="riwayat.php">Riwayat</a><a class="nav-link active" href="profil.php">Profil</a></nav><div class="topbar-actions"><span class="driver-chip"><span class="online-dot"></span><?= e($driver['nama']) ?></span><a class="logout-link" href="logout.php">Keluar</a></div></header>
<main class="container page-content"><section class="page-title"><div><p class="eyebrow">AKUN DRIVER</p><h1>Profil saya</h1><p class="subheading">Informasi akun dan ringkasan aktivitas Anda.</p></div><div class="online-badge"><span class="online-dot"></span> Aktif</div></section>
<section class="profile-grid"><div class="panel profile-card"><div class="profile-avatar"><?= e(strtoupper(substr($driver['nama'], 0, 1))) ?></div><h2><?= e($driver['nama']) ?></h2><p class="profile-role">Driver NAIK O</p><div class="profile-detail"><span>Email</span><strong><?= e($driver['email']) ?></strong></div><div class="profile-detail"><span>Status akun</span><strong class="accepted-status">Aktif dan terverifikasi</strong></div></div><div class="panel profile-summary"><p class="eyebrow">RINGKASAN</p><h2>Aktivitas order</h2><div class="profile-stat"><span>Total order</span><strong><?= e($summary['total'] ?? 0) ?></strong></div><div class="profile-stat"><span>Order tersedia</span><strong><?= e($summary['tersedia'] ?? 0) ?></strong></div><div class="profile-stat"><span>Order diterima</span><strong><?= e($summary['diterima'] ?? 0) ?></strong></div></div></section></main></body></html>
