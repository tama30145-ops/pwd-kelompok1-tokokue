<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_prepare($koneksi, "
    SELECT transaksi.*, pelanggan.nama_pelanggan,
           pelanggan.no_telepon, user.nama_lengkap
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN user ON transaksi.id_user = user.id_user
    WHERE transaksi.id_transaksi = ?
");

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

$transaksi = mysqli_fetch_assoc($result);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

$detail_query = mysqli_prepare($koneksi, "
    SELECT detail_transaksi.*, produk.nama_produk, produk.harga
    FROM detail_transaksi
    JOIN produk ON detail_transaksi.id_produk = produk.id_produk
    WHERE detail_transaksi.id_transaksi = ?
");

mysqli_stmt_bind_param($detail_query, "i", $id);
mysqli_stmt_execute($detail_query);
$detail = mysqli_stmt_get_result($detail_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="transaksi-page">

<h2>Detail Transaksi Penjualan</h2>

<h3>Informasi Transaksi</h3>

<p>ID Transaksi: <?= $transaksi['id_transaksi']; ?></p>
<p>Tanggal: <?= htmlspecialchars($transaksi['tanggal']); ?></p>
<p>Pelanggan: <?= htmlspecialchars($transaksi['nama_pelanggan']); ?></p>
<p>No. Telepon: <?= htmlspecialchars($transaksi['no_telepon']); ?></p>
<p>Kasir: <?= htmlspecialchars($transaksi['nama_lengkap']); ?></p>

<h3>Rincian Produk</h3>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>

    <?php
    $no = 1;

    while ($d = mysqli_fetch_assoc($detail)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['nama_produk']); ?></td>
        <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
        <td><?= $d['jumlah']; ?></td>
        <td>Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
    </tr>

    <?php } ?>
</table>

<h3>Total Transaksi</h3>

<p>
    <strong>
        Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?>
    </strong>
</p>

<h3>Informasi Pembayaran</h3>

<?php
$pembayaran = mysqli_query($koneksi, "
    SELECT tanggal_pembayaran, metode_pembayaran, jumlah_bayar
    FROM detail_transaksi
    WHERE id_transaksi = $id
");

while ($b = mysqli_fetch_assoc($pembayaran)) {
?>

<p>Tanggal Pembayaran: <?= htmlspecialchars($b['tanggal_pembayaran']); ?></p>
<p>Metode Pembayaran: <?= htmlspecialchars($b['metode_pembayaran']); ?></p>
<p>Jumlah Bayar: Rp <?= number_format($b['jumlah_bayar'], 0, ',', '.'); ?></p>

<?php } ?>

<br>

<a href="index.php" class="btn">Kembali ke Data Transaksi</a>

<script src="../assets/script.js"></script>

</body>
</html>
