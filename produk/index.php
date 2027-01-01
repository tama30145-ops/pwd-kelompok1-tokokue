
<?php
require_once "../auth.php";
require_once "../koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT * FROM produk
    ORDER BY id_produk DESC
");

$gambar_produk = [
    "Brownies Cokelat" => "brownies.jpg",
    "Nastar" => "nastar.jpg",
    "Donat" => "donat.jpg",
    "Bolu Panggang" => "bolu.jpg",
    "Kue Ulang Tahun" => "kue ultah.jpg",
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk Kue</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="produk-page">

<h2>Data Produk Kue</h2>

<a href="tambah.php" class="btn">+ Tambah Produk</a>
<a href="../dashboard.php" class="btn">Kembali</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($query)) {
        $nama = $data['nama_produk'];
        $gambar = $gambar_produk[$nama] ?? "";
    ?>

    <tr>
        <td><?= $no++ ?></td>

        <td>
            <?php if ($gambar != "") { ?>
                <img src="../assets/produk/<?= htmlspecialchars($gambar) ?>"
                     alt="<?= htmlspecialchars($nama) ?>">
            <?php } else { ?>
                Belum ada gambar
            <?php } ?>
        </td>

        <td><?= htmlspecialchars($nama) ?></td>

        <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>

        <td><?= $data['stok'] ?></td>

        <td>
            <a href="edit.php?id=<?= $data['id_produk'] ?>">Edit</a>

            <form action="hapus.php" method="POST"
                  style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                <input type="hidden" name="id"
                       value="<?= $data['id_produk'] ?>">

                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>

    <?php } ?>
</table>

<script src="../assets/script.js"></script>

</body>
</html>
