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