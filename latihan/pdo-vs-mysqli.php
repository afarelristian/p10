<?php
declare(strict_types=1);
$cari = "%kopi%";
echo "<pre>";

$pdo = new PDO("mysql:host=localhost;dbname=toko_umkm;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$stmt = $pdo->prepare("SELECT kode, nama FROM produk WHERE nama LIKE :cari");
$stmt->execute(["cari" => $cari]);
echo "PDO : ";
print_r($stmt->fetchAll());

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli("localhost", "root", "", "toko_umkm");
$db->set_charset("utf8mb4");
$stmt2 = $db->prepare("SELECT kode, nama FROM produk WHERE nama LIKE ?");
$stmt2->bind_param("s", $cari);
$stmt2->execute();
echo "MySQLi : ";
print_r($stmt2->get_result()->fetch_all(MYSQLI_ASSOC));
echo "</pre>";
