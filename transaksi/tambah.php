<?php
require_once "../koneksi.php";
require_once "../auth.php";

$pesan = "";

$pelanggan = mysqli_query($koneksi, "
    SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC
");

$produk = mysqli_query($koneksi, "
    SELECT * FROM produk ORDER BY nama_produk ASC
");

$daftar_produk = [];

while ($p = mysqli_fetch_assoc($produk)) {
    $daftar_produk[] = $p;
}

if (isset($_POST['simpan'])) {

    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $id_produk = $_POST['id_produk'] ?? [];
    $jumlah = $_POST['jumlah'] ?? [];
    $tanggal_pembayaran = $_POST['tanggal_pembayaran'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $jumlah_bayar = (int) $_POST['jumlah_bayar'];
    $id_user = (int) $_SESSION['user_id'];

    $metode_valid = ['Tunai', 'Transfer', 'QRIS'];

    if (count($id_produk) == 0 || count($id_produk) != count($jumlah)) {
        $pesan = "Silakan pilih produk terlebih dahulu.";
    } elseif (!in_array($metode_pembayaran, $metode_valid)) {
        $pesan = "Metode pembayaran tidak valid.";
    } elseif ($jumlah_bayar < 0) {
        $pesan = "Jumlah bayar tidak valid.";
    } else {

        mysqli_begin_transaction($koneksi);

        try {
            $items = [];
            $total = 0;

            foreach ($id_produk as $i => $id) {
                $id = (int) $id;
                $beli = (int) $jumlah[$i];

                if ($id <= 0 || $beli <= 0) {
                    throw new Exception("Data produk atau jumlah beli tidak valid.");
                }

                $cek = mysqli_query($koneksi, "
                    SELECT harga, stok
                    FROM produk
                    WHERE id_produk = $id
                    FOR UPDATE
                ");

                $data = mysqli_fetch_assoc($cek);

                if (!$data) {
                    throw new Exception("Produk tidak ditemukan.");
                }

                if ($beli > $data['stok']) {
                    throw new Exception("Stok salah satu produk tidak mencukupi.");
                }

                $subtotal = (int) $data['harga'] * $beli;
                $total += $subtotal;

                $items[] = [
                    'id_produk' => $id,
                    'jumlah' => $beli,
                    'subtotal' => $subtotal
                ];
            }

            if ($jumlah_bayar < $total) {
                throw new Exception("Jumlah bayar kurang dari total transaksi.");
            }

            $tanggal = date('Y-m-d H:i:s');
            $tanggal_bayar = $tanggal_pembayaran . ' ' . date('H:i:s');

            $simpan = mysqli_prepare($koneksi, "
                INSERT INTO transaksi
                (tanggal, id_user, id_pelanggan, total)
                VALUES (?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $simpan,
                "siii",
                $tanggal,
                $id_user,
                $id_pelanggan,
                $total
            );

            if (!mysqli_stmt_execute($simpan)) {
                throw new Exception("Transaksi gagal disimpan.");
            }

            $id_transaksi = mysqli_insert_id($koneksi);

            foreach ($items as $item) {

                $detail = mysqli_prepare($koneksi, "
                    INSERT INTO detail_transaksi
                    (id_transaksi, id_produk, jumlah, subtotal,
                     tanggal_pembayaran, metode_pembayaran, jumlah_bayar)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                mysqli_stmt_bind_param(
                    $detail,
                    "iiiissi",
                    $id_transaksi,
                    $item['id_produk'],
                    $item['jumlah'],
                    $item['subtotal'],
                    $tanggal_bayar,
                    $metode_pembayaran,
                    $jumlah_bayar
                );

                if (!mysqli_stmt_execute($detail)) {
                    throw new Exception("Detail transaksi gagal disimpan.");
                }

                $update = mysqli_prepare($koneksi, "
                    UPDATE produk
                    SET stok = stok - ?
                    WHERE id_produk = ? AND stok >= ?
                ");

                mysqli_stmt_bind_param(
                    $update,
                    "iii",
                    $item['jumlah'],
                    $item['id_produk'],
                    $item['jumlah']
                );

                if (!mysqli_stmt_execute($update) ||
                    mysqli_stmt_affected_rows($update) == 0) {
                    throw new Exception("Stok produk gagal diperbarui.");
                }
            }

            mysqli_commit($koneksi);

            header("Location: index.php");
            exit;

        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $pesan = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body class="transaksi-page">

<h2>Tambah Transaksi Penjualan</h2>

<?php if ($pesan != "") { ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php } ?>

<form method="POST">

    <label>Pelanggan</label><br>
    <select name="id_pelanggan" required>
        <option value="">Pilih Pelanggan</option>

        <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $p['id_pelanggan']; ?>">
                <?= htmlspecialchars($p['nama_pelanggan']); ?>
            </option>
        <?php } ?>
    </select>

    <h3>Daftar Produk</h3>

    <div id="daftar-produk"></div>

    <button type="button" onclick="tambahProduk()">
        + Tambah Produk
    </button>

    <br><br>

    <label>Total Transaksi</label><br>
    <input type="text" id="total" value="0" readonly>

    <br>

    <label>Tanggal Pembayaran</label><br>
    <input type="date" name="tanggal_pembayaran"
           value="<?= date('Y-m-d'); ?>" required>

    <br>

    <label>Metode Pembayaran</label><br>
    <select name="metode_pembayaran" required>
        <option value="">Pilih Metode</option>
        <option value="Tunai">Tunai</option>
        <option value="Transfer">Transfer</option>
        <option value="QRIS">QRIS</option>
    </select>

    <br>

    <label>Jumlah Bayar</label><br>
    <input type="number" name="jumlah_bayar"
           id="jumlah_bayar" min="0" required>

    <br>

    <label>Kembalian</label><br>
    <input type="text" id="kembalian" value="0" readonly>

    <br>

    <button type="submit" name="simpan">Simpan Transaksi</button>
    <a href="index.php" class="btn">Batal</a>

</form>

<template id="template-produk">
    <div class="baris-produk">

        <hr>

        <label>Produk</label><br>
        <select name="id_produk[]" class="pilih-produk" required>
            <option value="">Pilih Produk</option>

            <?php foreach ($daftar_produk as $p) { ?>
                <option value="<?= $p['id_produk']; ?>"
                    data-harga="<?= $p['harga']; ?>"
                    data-stok="<?= $p['stok']; ?>">
                    <?= htmlspecialchars($p['nama_produk']); ?>
                </option>
            <?php } ?>

        </select>

        <br>

        <label>Harga</label><br>
        <input type="text" class="harga" readonly>

        <br>

        <label>Stok</label><br>
        <input type="text" class="stok" readonly>

        <br>

        <label>Jumlah Beli</label><br>
        <input type="number" name="jumlah[]" class="jumlah"
               min="1" required>

        <br>

        <label>Subtotal</label><br>
        <input type="text" class="subtotal" value="0" readonly>

        <br>

        <button type="button" class="hapus-produk"
                onclick="hapusProduk(this)">
            Hapus Produk
        </button><br><br>

    </div>
</template>

<script>
const daftarProduk = document.getElementById('daftar-produk');

function tambahProduk() {
    const template = document.getElementById('template-produk');
    const salinan = template.content.cloneNode(true);

    daftarProduk.appendChild(salinan);
}

function hapusProduk(tombol) {
    tombol.closest('.baris-produk').remove();
    hitungTotal();
}

daftarProduk.addEventListener('change', function(e) {
    if (e.target.classList.contains('pilih-produk')) {
        const baris = e.target.closest('.baris-produk');
        const pilihan = e.target.options[e.target.selectedIndex];

        baris.querySelector('.harga').value =
            pilihan.dataset.harga || 0;

        baris.querySelector('.stok').value =
            pilihan.dataset.stok || 0;

        hitungTotal();
    }
});

daftarProduk.addEventListener('input', function(e) {
    if (e.target.classList.contains('jumlah')) {
        hitungTotal();
    }
});

document.getElementById('jumlah_bayar').addEventListener('input', hitungTotal);

function hitungTotal() {
    let total = 0;

    document.querySelectorAll('.baris-produk').forEach(function(baris) {
        const harga = Number(baris.querySelector('.harga').value || 0);
        const jumlah = Number(baris.querySelector('.jumlah').value || 0);
        const subtotal = harga * jumlah;

        baris.querySelector('.subtotal').value = subtotal;
        total += subtotal;
    });

    document.getElementById('total').value = total;

    const bayar = Number(document.getElementById('jumlah_bayar').value || 0);
    const kembalian = bayar - total;

    document.getElementById('kembalian').value =
        kembalian >= 0 ? kembalian : 0;
}

tambahProduk();
</script>

</body>
</html>
