<?php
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
    <style>
        * { box-sizing: border-box; }
body {
    margin: 0;
    font-family: "Segoe UI", Verdana, sans-serif;
    background: linear-gradient(180deg, #e0f7fa, #f4f0ff);
    min-height: 100vh;
    color: #24324a;
}

/* Judul */
header {
    background: linear-gradient(135deg, #0891b2, #6d5dfc);
    color: white;
    text-align: center;
    padding: 24px 16px 56px;
}
header h1 { margin: 0; font-size: 2rem; }
header h1::before { content: "🧺 "; }
header::after { content: "Bersih, wangi, dan rapi"; opacity: .9; }

main { max-width: 900px; margin: -32px auto 0; padding: 0 16px 24px; }

/* Kartu */
.kolom { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; }
form, section {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 8px 24px rgba(60, 60, 120, .12);
}
h2 {
    margin-top: 0;
    font-size: 1.1rem;
    color: #5546d6;
    border-bottom: 3px solid #e6e2ff;
    padding-bottom: 8px;
}

/* Form */
label { display: block; margin-bottom: 12px; font-weight: 600; font-size: .9rem; }
input, select {
    display: block;
    width: 100%;
    margin-top: 4px;
    padding: 10px;
    border: 2px solid #dbe4f0;
    border-radius: 10px;
    font: inherit;
}
input:focus, select:focus { border-color: #6d5dfc; outline: none; }
button {
    width: 100%;
    padding: 12px;
    border: 0;
    border-radius: 10px;
    background: linear-gradient(135deg, #0891b2, #6d5dfc);
    color: white;
    font-weight: bold;
    cursor: pointer;
}
button:hover { filter: brightness(1.1); }

/* Pesan */
.info {
    background: #fff8d6;
    border-left: 6px solid #f5b700;
    border-radius: 10px;
    padding: 14px;
    box-shadow: 0 8px 24px rgba(60, 60, 120, .12);
}

/* Tabel */
.geser { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: .9rem; }
th { background: #5546d6; color: white; }
th, td { padding: 10px; text-align: left; border-bottom: 1px solid #e6e2ff; }
tr:nth-child(even) td { background: #f6f5ff; }

@media (max-width: 650px) {
    .kolom { grid-template-columns: 1fr; }
}
</style>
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
