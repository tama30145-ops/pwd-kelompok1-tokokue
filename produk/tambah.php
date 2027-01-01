<?php
require_once "../auth.php";
require_once "../koneksi.php";

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama_produk'];
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $query = mysqli_prepare($koneksi, "
        INSERT INTO produk (nama_produk, harga, stok)
        VALUES (?, ?, ?)
    ");

    mysqli_stmt_bind_param($query, "sii", $nama, $harga, $stok);

    if (mysqli_stmt_execute($query)) {
        header("Location: index.php");
        exit;
    }

    echo "Gagal menambahkan produk.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="produk-page">

    <h2>Tambah Produk Kue</h2>

    <form method="POST">

        <label>Nama Produk</label><br>
        <input type="text" name="nama_produk" placeholder="Masukkan nama produk" required>

        <br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0" placeholder="Masukkan harga produk" required>

        <br>

        <label>Stok</label><br>
        <input type="number" name="stok" min="0" placeholder="Masukkan jumlah stok" required>

        <br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>

    </form>

</body>
</html>
