<?php
require_once "../koneksi.php";
require_once "../auth.php";

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
</head>
<body>

<h2>Data Pelanggan</h2>

<a href="tambah.php">+ Tambah Pelanggan</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Pelanggan</th>
        <th>No. Telepon</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
        <td><?= htmlspecialchars($data['no_telp']); ?></td>
        <td><?= htmlspecialchars($data['alamat']); ?></td>
        <td>
            <a href="edit.php?id=<?= $data['id_pelanggan']; ?>">Edit</a>

            <form action="hapus.php" method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                <input type="hidden" name="id_pelanggan"
                       value="<?= $data['id_pelanggan']; ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="../dashboard.php">Kembali ke Dashboard</a>

</body>
</html>