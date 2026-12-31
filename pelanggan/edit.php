<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM pelanggan WHERE id_pelanggan = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data pelanggan tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $update = mysqli_query($koneksi, "
        UPDATE pelanggan SET
        nama_pelanggan = '$nama',
        no_telp = '$no_telp',
        alamat = '$alamat'
        WHERE id_pelanggan = $id
    ");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah data pelanggan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
</head>
<body>

<h2>Edit Pelanggan</h2>

<?php if (isset($error)) echo "<p>$error</p>"; ?>

<form method="POST">
    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan"
           value="<?= htmlspecialchars($data['nama_pelanggan']); ?>" required><br><br>

    <label>No. Telepon</label><br>
    <input type="text" name="no_telp"
           value="<?= htmlspecialchars($data['no_telp']); ?>" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required><?= htmlspecialchars($data['alamat']); ?></textarea><br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>