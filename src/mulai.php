<?php
// Persiapan yang dipakai index.php dan proses.php
session_start();
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/service.php';

$db = new MysqlDatabase();
$kasir = new KasirService($db);

// [LP1] array: daftar pilihan
$layanan = [new CuciKering(), new CuciLipat(), new CuciSetrika()];
$metode  = [new Cash(), new Qris()];


