<?php
require_once "../koneksi.php";
require_once "../auth.php";

$query = "SELECT transaksi.*, pelanggan.nama_pelanggan,
          user.nama_lengkap
          FROM transaksi
          JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
          JOIN user ON transaksi.id_user = user.id_user
          ORDER BY transaksi.id_transaksi DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="transaksi-page">

<h2>Data Transaksi Penjualan</h2>

<a href="tambah.php" class="btn">+ Tambah Transaksi</a>
<a href="../dashboard.php" class="btn">Kembali ke Dashboard</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>ID Transaksi</th>
        <th>Tanggal</th>
        <th>Pelanggan</th>
        <th>Kasir</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['id_transaksi']; ?></td>
        <td><?= $data['tanggal']; ?></td>
        <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
        <td><?= htmlspecialchars($data['nama_lengkap']); ?></td>
        <td>Rp <?= number_format($data['total'], 0, ',', '.'); ?></td>
        <td>
            <a href="detail.php?id=<?= $data['id_transaksi']; ?>">Detail</a>
        </td>
    </tr>

    <?php } ?>

</table>

<script src="../assets/script.js"></script>

</body>
</html>
