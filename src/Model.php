<?php

class Pelanggan
{
    private string $nama;
    private string $telepon;

    public function __construct(string $nama, string $telepon)
    {
        $this->nama = $nama;
        $this->setTelepon($telepon);
    }

    public function setTelepon(string $telepon): void
    {
        if (strlen($telepon) < 6) {
            throw new Exception("Nomor telepon minimal 6 angka.");
        }
        $this->telepon = $telepon;
    }

    public function getNama(): string { return $this->nama; }
    public function getTelepon(): string { return $this->telepon; }
}

abstract class Layanan
{
    protected int $harga; 


    final public function getHarga(): int { return $this->harga; }

    public function estimasi(): string { return "2 hari"; }

    abstract public function getNama(): string; 
}

class CuciKering extends Layanan
{
    protected int $harga = 5000;
    public function getNama(): string { return "Cuci Kering"; }
}

class CuciLipat extends Layanan
{
    protected int $harga = 6000;
    public function getNama(): string { return "Cuci Lipat"; }
}

class CuciSetrika extends Layanan
{
    protected int $harga = 8000;
    public function getNama(): string { return "Cuci Setrika"; }

    public function estimasi(): string { return parent::estimasi() . " + 1 hari"; }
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