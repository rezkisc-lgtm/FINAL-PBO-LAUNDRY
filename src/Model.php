<?php
// [LP2] class & konstruktor, [LP3] enkapsulasi
class Pelanggan
{
    private string $nama;
    private string $telepon;

    public function __construct(string $nama, string $telepon)
    {
        $this->nama = $nama;
        $this->setTelepon($telepon);
    }

    // [LP3] setter: mengisi data sambil diperiksa
    public function setTelepon(string $telepon): void
    {
        if (strlen($telepon) < 6) {
            throw new Exception("Nomor telepon minimal 6 angka.");
        }
        $this->telepon = $telepon;
    }

    // [LP3] getter: membaca data private
    public function getNama(): string { return $this->nama; }
    public function getTelepon(): string { return $this->telepon; }
}

class Transaksi
{
    private Pelanggan $pelanggan;
    private Layanan $layanan;
    private float $berat;

    public function __construct(Pelanggan $pelanggan, Layanan $layanan, float $berat)
    {
        if ($berat <= 0) {
            throw new Exception("Berat harus lebih dari 0.");
        }
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->berat = $berat;
    }

    public function total(): int
    {
        return (int) round($this->berat * $this->layanan->getHarga());
    }

    public function keArray(): array
    {
        return [
            'tanggal'   => date('d-m-Y H:i'),
            'pelanggan' => $this->pelanggan->getNama(),
            'layanan'   => $this->layanan->getNama(),
            'berat'     => $this->berat,
            'total'     => $this->total(),
        ];
    }
}