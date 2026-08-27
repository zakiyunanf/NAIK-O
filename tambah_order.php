<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['driver_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
$jemput = trim($_POST['jemput'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');
$harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_INT);

if ($nama_pelanggan === '' || $jemput === '' || $tujuan === '' || $harga === false || $harga < 1) {
    $_SESSION['pesan'] = 'Data order belum lengkap atau harga tidak valid.';
    header("Location: dashboard.php");
    exit;
}

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO orderan (nama_pelanggan, jemput, tujuan, harga, status)
     VALUES (?, ?, ?, ?, 'tersedia')");

if (!$stmt) {
    $_SESSION['pesan'] = 'Order gagal ditambahkan: tabel orderan belum tersedia.';
    header("Location: dashboard.php");
    exit;
}

mysqli_stmt_bind_param($stmt, 'sssi', $nama_pelanggan, $jemput, $tujuan, $harga);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['pesan'] = 'Order berhasil ditambahkan dan sekarang tersedia.';
} else {
    $_SESSION['pesan'] = 'Order gagal ditambahkan.';
}

mysqli_stmt_close($stmt);
header("Location: dashboard.php");
exit;
?>