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

if ($nama_pelanggan === '' || $jemput === '' || $tujuan === '') {
    $_SESSION['pesan'] = 'Data order belum lengkap.';
    header("Location: dashboard.php");
    exit;
}

$distance = google_maps_distance($jemput, $tujuan);
if ($distance === false || $distance['meters'] < 1) {
    $_SESSION['pesan'] = 'Jarak tidak dapat dihitung. Pastikan lokasi valid dan koneksi internet aktif.';
    header("Location: dashboard.php");
    exit;
}

$fare = calculate_trip_price($distance['meters']);
$harga = $fare['price'];
$jarak_km = $fare['kilometers'];
$jarak_tampil = $distance['text'];

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO orderan (nama_pelanggan, jemput, tujuan, harga, jarak_km, status)
     VALUES (?, ?, ?, ?, ?, 'tersedia')");

if (!$stmt) {
    $_SESSION['pesan'] = 'Order gagal ditambahkan: tabel orderan belum tersedia.';
    header("Location: dashboard.php");
    exit;
}

mysqli_stmt_bind_param($stmt, 'sssii', $nama_pelanggan, $jemput, $tujuan, $harga, $jarak_km);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['pesan'] = sprintf(
        'Order berhasil ditambahkan. Harga: Rp %s | Jarak tempuh: %s km.',
        number_format($harga, 0, ',', '.'),
        $jarak_tampil
    );
} else {
    $_SESSION['pesan'] = 'Order gagal ditambahkan.';
}

mysqli_stmt_close($stmt);
header("Location: dashboard.php");
exit;
?>