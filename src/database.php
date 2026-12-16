<?php
 
interface Penyimpanan
{
    public function ambil(string $tabel): array;
    public function tambah(string $tabel, array $data): void;
}
 
class MysqlDatabase implements Penyimpanan
{
    private PDO $koneksi;
 
    public function __construct()
    {
        $this->koneksi = new PDO("mysql:host=localhost;dbname=laundry", "root", "");
        $this->koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
 
    public function ambil(string $tabel): array
    {
        return $this->koneksi->query("SELECT * FROM $tabel ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function tambah(string $tabel, array $data): void
    {
        $kolom = implode(', ', array_keys($data));
        $tanya = implode(', ', array_fill(0, count($data), '?'));
 
        $this->koneksi->prepare("INSERT INTO $tabel ($kolom) VALUES ($tanya)")
            ->execute(array_values($data));
    }
}