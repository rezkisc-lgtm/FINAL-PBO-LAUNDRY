<?phpg
// TAMPILAN: form dan tabel
require_once __DIR__ . '/src/mulai.php';

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

// [LP2] fungsi: mencegah input berbahaya tampil sebagai HTML
function aman($teks) { return htmlspecialchars((string) $teks); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kasir Laundry</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>Kasir Laundry</h1></header>
<main>
    <?php if ($pesan): ?><p class="info struk"><?= aman($pesan) ?></p><?php endif; ?>

    <div class="kolom">
        <form method="post" action="proses.php">
            <h2>1. Data Pelanggan</h2>
            <label>Nama <input name="nama" required></label>
            <label>No. Telepon <input name="telepon" required></label>
            <button name="simpan_pelanggan">Simpan</button>
        </form>

        <form method="post" action="proses.php">
            <h2>2. Transaksi</h2>
            <label>Pelanggan
                <select name="pelanggan" required>
                    <?php foreach ($db->ambil('pelanggan') as $i => $p): ?>
                    <option value="<?= $i ?>"><?= aman($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Layanan
                <select name="layanan">
                    <?php foreach ($layanan as $i => $l): ?>
                    <option value="<?= $i ?>"><?= $l->getNama() ?> - Rp <?= $l->getHarga() ?>/kg (<?= $l->estimasi() ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Berat (kg) <input name="berat" type="number" step="0.1" min="0.1" required></label>
            <label>Pembayaran
                <select name="metode">
                    <?php foreach ($metode as $i => $m): ?>
                    <option value="<?= $i ?>"><?= $m->nama() ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Uang (khusus Cash) <input name="uang" type="number" min="0"></label>
            <button name="bayar">Bayar</button>
        </form>
    </div>

    <section class="geser">
        <h2>3. Riwayat Transaksi</h2>
        <table>
            <tr><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Kg</th><th>Total</th><th>Metode</th></tr>
            <?php foreach ($db->ambil('transaksi') as $t): ?>
            <tr>
                <td><?= aman($t['tanggal']) ?></td>
                <td><?= aman($t['pelanggan']) ?></td>
                <td><?= aman($t['layanan']) ?></td>
                <td><?= aman($t['berat']) ?></td>
                <td>Rp <?= aman($t['total']) ?></td>
                <td><?= aman($t['metode']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</main>
</body>
</html>
