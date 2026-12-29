<?php
require_once __DIR__ . "/../koneksi.php";
require_once __DIR__ . "/../auth.php";

$id_transaksi = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = "SELECT transaksi.*, 
                 pelanggan.nama_pelanggan,
                 pelanggan.no_telepon,
                 user.nama_lengkap
          FROM transaksi
          JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
          JOIN user ON transaksi.id_user = user.id_user
          WHERE transaksi.id_transaksi = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$transaksi = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$transaksi) {
    die("Data transaksi tidak ditemukan.");
}

$query = "SELECT detail_transaksi.*,
                 produk.nama_produk,
                 produk.harga
          FROM detail_transaksi
          JOIN produk ON detail_transaksi.id_produk = produk.id_produk
          WHERE detail_transaksi.id_transaksi = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$result_detail = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
</head>
<body>

<h2>Detail Transaksi Penjualan</h2>

<h3>Informasi Transaksi</h3>

<table cellpadding="8">
    <tr>
        <td>ID Transaksi</td>
        <td>: <?= $transaksi['id_transaksi']; ?></td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td>: <?= htmlspecialchars($transaksi['tanggal']); ?></td>
    </tr>
    <tr>
        <td>Pelanggan</td>
        <td>: <?= htmlspecialchars($transaksi['nama_pelanggan']); ?></td>
    </tr>
    <tr>
        <td>No. Telepon</td>
        <td>: <?= htmlspecialchars($transaksi['no_telepon']); ?></td>
    </tr>
    <tr>
        <td>Kasir</td>
        <td>: <?= htmlspecialchars($transaksi['nama_lengkap']); ?></td>
    </tr>
</table>

<br>

<h3>Rincian Produk</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>

    <?php
    $no = 1;
    $total_detail = 0;

    while ($detail = mysqli_fetch_assoc($result_detail)) {
        $total_detail += $detail['subtotal'];
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($detail['nama_produk']); ?></td>
        <td>Rp <?= number_format($detail['harga'], 0, ',', '.'); ?></td>
        <td><?= $detail['jumlah']; ?></td>
        <td>Rp <?= number_format($detail['subtotal'], 0, ',', '.'); ?></td>
    </tr>

    <?php } ?>
</table>

<br>

<h3>Total Transaksi</h3>
<p>Rp <?= number_format($transaksi['total'], 0, ',', '.'); ?></p>

<h3>Informasi Pembayaran</h3>

<?php
mysqli_data_seek($result_detail, 0);
while ($detail = mysqli_fetch_assoc($result_detail)) {
?>

<table cellpadding="8">
    <tr>
        <td>Tanggal Pembayaran</td>
        <td>: <?= htmlspecialchars($detail['tanggal_pembayaran']); ?></td>
    </tr>
    <tr>
        <td>Metode Pembayaran</td>
        <td>: <?= htmlspecialchars($detail['metode_pembayaran']); ?></td>
    </tr>
    <tr>
        <td>Jumlah Bayar</td>
        <td>: Rp <?= number_format($detail['jumlah_bayar'], 0, ',', '.'); ?></td>
    </tr>
</table>

<?php } ?>

<br>

<a href="index.php">Kembali ke Data Transaksi</a>

</body>
</html>