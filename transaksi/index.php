<?php
require_once "../koneksi.php";
require_once "../auth.php";

$query = mysqli_query($koneksi, "
    SELECT
        t.id_transaksi,
        t.tanggal,
        t.total,
        p.nama_pelanggan,
        u.nama_lengkap
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    JOIN users u ON t.id_user = u.id_user
    ORDER BY t.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
</head>
<body>

<h2>Data Transaksi Penjualan</h2>

<a href="tambah.php">+ Tambah Transaksi</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>ID Transaksi</th>
        <th>Tanggal</th>
        <th>Pelanggan</th>
        <th>Petugas</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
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

<br>
<a href="../dashboard.php">Kembali ke Dashboard</a>

</body>
</html>