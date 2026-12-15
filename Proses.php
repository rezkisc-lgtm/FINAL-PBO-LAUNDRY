<?php
// PROSES: menerima data dari form
require_once __DIR__ . '/src/mulai.php';

try {
    if (isset($_POST['simpan_pelanggan'])) {
        $p = new Pelanggan($_POST['nama'], $_POST['telepon']);
        $db->tambah('pelanggan', ['nama' => $p->getNama(), 'telepon' => $p->getTelepon()]);
        $_SESSION['pesan'] = "Pelanggan berhasil disimpan.";
    }

    if (isset($_POST['bayar'])) {
        $data = $db->ambil('pelanggan')[$_POST['pelanggan']];
        $transaksi = new Transaksi(
            new Pelanggan($data['nama'], $data['telepon']),
            $layanan[$_POST['layanan']],
            (float) $_POST['berat']
        );
        $struk = $kasir->bayar($transaksi, $metode[$_POST['metode']], (int) $_POST['uang']);
        $_SESSION['pesan'] = "Berhasil! Total Rp {$struk['total']}, "
            . "bayar {$struk['metode']}, kembalian Rp {$struk['kembalian']}.";
    }
} catch (Exception $e) {
    $_SESSION['pesan'] = $e->getMessage();
}

header('Location: index.php'); // kembali ke halaman utama
