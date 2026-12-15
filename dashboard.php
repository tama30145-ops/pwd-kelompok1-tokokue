<?php
require_once "auth.php";
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Toko Kue</title>
</head>
<body>

<h2>Dashboard Penjualan Toko Kue</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>!</p>

<hr>

<h3>Menu Utama</h3>

<ul>
    <li><a href="pelanggan/index.php">Data Pelanggan</a></li>
    <li><a href="produk/index.php">Data Produk</a></li>
    <li><a href="transaksi/index.php">Transaksi Penjualan</a></li>
    <li><a href="pembayaran/index.php">Data Pembayaran</a></li>
</ul>

<a href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a>

</body>
</html>