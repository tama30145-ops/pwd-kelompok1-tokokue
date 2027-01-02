<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM produk WHERE id_produk = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data produk tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $update = mysqli_query($koneksi, "
        UPDATE produk SET
        nama_produk = '$nama',
        harga = $harga,
        stok = $stok
        WHERE id_produk = $id
    ");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah data produk.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="edit-produk-page">

    <h2>Edit Produk Kue</h2>

    <?php if (isset($error)) echo "<p>$error</p>"; ?>

<form method="POST">
    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk"
           value="<?= htmlspecialchars($data['nama_produk']); ?>" required><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" min="0"
           value="<?= $data['harga']; ?>" required><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" min="0"
           value="<?= $data['stok']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>