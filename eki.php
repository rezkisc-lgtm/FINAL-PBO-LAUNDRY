
<?php

require_once 'Model.php';

class Database implements PenyimpananTransaksi
{
    private PDO $conn;

    public function __construct()
    {
        $host = "localhost";
        $dbname = "kasir_laundry";
        $username = "root";
        $password = "";

        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Menyimpan transaksi
    public function simpan(array $data): bool
    {
        $sql = "INSERT INTO transaksi
        (
            nama_pelanggan,
            no_hp,
            alamat,
            layanan,
            berat,
            harga_per_kg,
            total,
            metode_pembayaran,
            uang_dibayar,
            kembalian,
            status
        )
        VALUES
        (
            :nama,
            :no_hp,
            :alamat,
            :layanan,
            :berat,
            :harga,
            :total,
            :metode,
            :uang,
            :kembalian,
            :status
        )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nama' => $data['nama_pelanggan'],
            ':no_hp' => $data['no_hp'],
            ':alamat' => $data['alamat'],
            ':layanan' => $data['layanan'],
            ':berat' => $data['berat'],
            ':harga' => $data['harga_per_kg'],
            ':total' => $data['total'],
            ':metode' => $data['metode_pembayaran'],
            ':uang' => $data['uang_dibayar'],
            ':kembalian' => $data['kembalian'],
            ':status' => $data['status']
        ]);
    }

    // Mengambil semua riwayat transaksi
    public function ambilSemua(): array
    {
        $sql = "SELECT * FROM transaksi ORDER BY id DESC";

        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
