<?php
require_once "../koneksi.php";
require_once "../auth.php";

if (isset($_POST['id_pelanggan'])) {
    $id = (int) $_POST['id_pelanggan'];

    $query = mysqli_query($koneksi, "
        DELETE FROM pelanggan
        WHERE id_pelanggan = $id
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        die("Pelanggan tidak dapat dihapus karena masih digunakan dalam transaksi.");
    }
}

header("Location: index.php");
exit;
?>