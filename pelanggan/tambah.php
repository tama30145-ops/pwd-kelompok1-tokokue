<?php
require_once "../koneksi.php";
require_once "../auth.php";

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $query = mysqli_query($koneksi, "
        INSERT INTO pelanggan (nama_pelanggan, no_telp, alamat)
        VALUES ('$nama', '$no_telp', '$alamat')
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menambahkan pelanggan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
</head>
<body>

<h2>Tambah Pelanggan</h2>

<?php if (isset($error)) echo "<p>$error</p>"; ?>

<form method="POST">
    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan" required><br><br>

    <label>No. Telepon</label><br>
    <input type="text" name="no_telp" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea><br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>