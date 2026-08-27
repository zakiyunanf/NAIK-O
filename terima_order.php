<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['driver_id'])) {
    header("Location: index.php");
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id !== false && $id > 0) {
    $stmt = mysqli_prepare($koneksi, "UPDATE orderan SET status='diterima' WHERE id=? AND status='tersedia'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $_SESSION['pesan'] = 'Order berhasil diterima.';
}

header("Location: dashboard.php");
exit;
?>