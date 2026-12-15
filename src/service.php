Navigation




























































































































































































Database
 · PHP
<?php
// DATABASE: simpan dan ambil data MySQL
 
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
        // pengaturan bawaan XAMPP: user root, tanpa password
        $this->koneksi = new PDO("mysql:host=localhost;dbname=laundry", "root", "");
        $this->koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
 
    // $tabel hanya diisi dari kode kita, bukan dari input pengguna
    public function ambil(string $tabel): array
    {
        return $this->koneksi->query("SELECT * FROM $tabel ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function tambah(string $tabel, array $data): void
    {
        $kolom = implode(', ', array_keys($data));
        $tanya = implode(', ', array_fill(0, count($data), '?'));
 
        // tanda ? mencegah SQL Injection
        $this->koneksi->prepare("INSERT INTO $tabel ($kolom) VALUES ($tanya)")
            ->execute(array_values($data));
    }
}