<?php
require_once "../koneksi.php";
require_once "../auth.php";

$pesan = "";

$query_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$query_produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");

if (isset($_POST['simpan'])) {

    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $id_produk = (int) $_POST['id_produk'];
    $jumlah = (int) $_POST['jumlah'];

    $tanggal = date('Y-m-d');
    $tanggal_pembayaran = $_POST['tanggal_pembayaran'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $jumlah_bayar = (float) $_POST['jumlah_bayar'];
    $id_user = (int) $_SESSION['user_id'];

    $stmt = mysqli_prepare($koneksi, "SELECT harga, stok FROM produk WHERE id_produk = ?");

    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$produk || $jumlah <= 0 || $id_pelanggan <= 0) {
        $pesan = "Data transaksi tidak valid.";
    } elseif ($jumlah > (int) $produk['stok']) {
        $pesan = "Stok produk tidak mencukupi.";
    } else {

        $harga = (float) $produk['harga'];
        $subtotal = $harga * $jumlah;
        $total = $subtotal;

        if ($jumlah_bayar < $total) {
            $pesan = "Jumlah pembayaran kurang dari total transaksi.";
        } else {

            mysqli_begin_transaction($koneksi);

            try {

                $query = "INSERT INTO transaksi (tanggal, id_user, id_pelanggan, total)
                          VALUES (?, ?, ?, ?)";

                $stmt = mysqli_prepare($koneksi, $query);
                mysqli_stmt_bind_param($stmt, "siid", $tanggal, $id_user, $id_pelanggan, $total);

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Gagal menyimpan transaksi.");
                }

                $id_transaksi = mysqli_insert_id($koneksi);
                mysqli_stmt_close($stmt);

                $query = "INSERT INTO detail_transaksi
                          (id_transaksi, id_produk, jumlah, subtotal, tanggal_pembayaran, metode_pembayaran, jumlah_bayar)
                          VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($koneksi, $query);
                mysqli_stmt_bind_param($stmt, "iiidssd", $id_transaksi, $id_produk, $jumlah, $subtotal, $tanggal_pembayaran, $metode_pembayaran, $jumlah_bayar);

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Gagal menyimpan detail transaksi.");
                }

                mysqli_stmt_close($stmt);

                $query = "UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?";

                $stmt = mysqli_prepare($koneksi, $query);
                mysqli_stmt_bind_param($stmt, "iii", $jumlah, $id_produk, $jumlah);

                if (!mysqli_stmt_execute($stmt) || mysqli_stmt_affected_rows($stmt) !== 1) {
                    throw new Exception("Gagal memperbarui stok produk.");
                }

                mysqli_stmt_close($stmt);

                mysqli_commit($koneksi);

                header("Location: index.php");
                exit;

            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                $pesan = $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
</head>
<body>

<h2>Tambah Transaksi Penjualan</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php } ?>

<form method="POST">

    <label>Pelanggan</label><br>
    <select name="id_pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php while ($pelanggan = mysqli_fetch_assoc($query_pelanggan)) { ?>
            <option value="<?= $pelanggan['id_pelanggan']; ?>">
                <?= htmlspecialchars($pelanggan['nama_pelanggan']); ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Produk</label><br>
    <select name="id_produk" id="produk" required>
        <option value="">-- Pilih Produk --</option>
        <?php while ($produk = mysqli_fetch_assoc($query_produk)) { ?>
            <option value="<?= $produk['id_produk']; ?>"
                    data-harga="<?= $produk['harga']; ?>"
                    data-stok="<?= $produk['stok']; ?>">
                <?= htmlspecialchars($produk['nama_produk']); ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Harga</label><br>
    <input type="text" id="harga" readonly>

    <br><br>

    <label>Stok Tersedia</label><br>
    <input type="text" id="stok" readonly>

    <br><br>

    <label>Jumlah Beli</label><br>
    <input type="number" name="jumlah" id="jumlah" min="1" required>

    <br><br>

    <label>Total</label><br>
    <input type="text" id="total" readonly>

    <br><br>

    <label>Tanggal Pembayaran</label><br>
    <input type="date" name="tanggal_pembayaran" value="<?= date('Y-m-d'); ?>" required>

    <br><br>

    <label>Metode Pembayaran</label><br>
    <select name="metode_pembayaran" required>
        <option value="">-- Pilih Metode --</option>
        <option value="Tunai">Tunai</option>
        <option value="Transfer">Transfer</option>
        <option value="QRIS">QRIS</option>
    </select>

    <br><br>

    <label>Jumlah Bayar</label><br>
    <input type="number" name="jumlah_bayar" id="jumlah_bayar" min="0" step="0.01" required>

    <br><br>

    <button type="submit" name="simpan">Simpan Transaksi</button>
    <a href="index.php">Batal</a>

</form>

<script>
const produk = document.getElementById('produk');
const jumlah = document.getElementById('jumlah');
const harga = document.getElementById('harga');
const stok = document.getElementById('stok');
const total = document.getElementById('total');

function hitungTotal() {
    const pilihan = produk.options[produk.selectedIndex];

    const hargaProduk = Number(pilihan.dataset.harga || 0);
    const stokProduk = Number(pilihan.dataset.stok || 0);
    const jumlahBeli = Number(jumlah.value || 0);

    harga.value = hargaProduk;
    stok.value = stokProduk;
    total.value = (hargaProduk * jumlahBeli).toLocaleString('id-ID');
}

produk.addEventListener('change', hitungTotal);
jumlah.addEventListener('input', hitungTotal);
</script>

</body>
</html>
