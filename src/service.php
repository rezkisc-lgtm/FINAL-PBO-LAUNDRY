
<?php

interface MetodePembayaran
{
    public function nama(): string;
    public function periksa(int $total, int $uang): void;
}

interface AdaKembalian
{
    public function kembalian(int $total, int $uang): int;
}

// [LP6] multiple interface
class Cash implements MetodePembayaran, AdaKembalian
{
    public function nama(): string { return "Cash"; }

    public function periksa(int $total, int $uang): void
    {
        if ($uang < $total) {
            throw new Exception("Uang kurang. Total: Rp $total");
        }
    }

    public function kembalian(int $total, int $uang): int { return $uang - $total; }
}

class Qris implements MetodePembayaran
{
    public function nama(): string { return "QRIS"; }
    public function periksa(int $total, int $uang): void {} // simulasi: selalu berhasil
}
class KasirService
{
    private Penyimpanan $db;

    public function __construct(Penyimpanan $db)
    {
        $this->db = $db;
    }


    public function bayar(Transaksi $transaksi, MetodePembayaran $metode, int $uang): array
    {
        $total = $transaksi->total();
        $metode->periksa($total, $uang);

        $data = $transaksi->keArray();
        $data['metode'] = $metode->nama();
        $data['bayar'] = $total;
        $data['kembalian'] = 0;

        if ($metode instanceof AdaKembalian) {
            $data['bayar'] = $uang;
            $data['kembalian'] = $metode->kembalian($total, $uang);
        }

        $this->db->tambah('transaksi', $data);
        return $data;
    }
}
