<?php
require_once "../koneksi.php";
require_once "../auth.php";

if (isset($_POST['id_produk'])) {
    $id = (int) $_POST['id_produk'];

    $query = mysqli_query($koneksi, "
        DELETE FROM produk
        WHERE id_produk = $id
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        die("Produk tidak dapat dihapus karena sudah digunakan dalam transaksi.");
    }
}

header("Location: index.php");
exit;
?>