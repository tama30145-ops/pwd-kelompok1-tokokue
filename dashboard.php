<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Toko Kue</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>

<div class="dashboard-page">

    <div class="dashboard-header">
<h2>Dashboard Penjualan Toko Kue</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</p>
</div>
<hr>

<h3>Menu Utama</h3>
<div class="dashboard-menu">

        <div class="dashboard-card">
            <h3>Data Pelanggan</h3>
            <p>Kelola data pelanggan toko kue.</p>
            <a href="pelanggan/index.php">Lihat Data</a>
        </div>

        <div class="dashboard-card">
            <h3>Data Produk</h3>
            <p>Kelola produk dan stok kue.</p>
            <a href="produk/index.php">Lihat Produk</a>
        </div>

        <div class="dashboard-card">
            <h3>Transaksi Penjualan</h3>
            <p>Kelola transaksi penjualan kue.</p>
            <a href="transaksi/index.php">Lihat Transaksi</a>
        </div>

    </div>

<a href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
</div>
</body>
</html>