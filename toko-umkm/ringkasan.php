<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

$ringkasan = ambilRingkasanKategori($pdo);
$totalProdukSemua = 0;
$totalStokSemua = 0;
$totalNilaiSemua = 0;

foreach ($ringkasan as $baris) {
    $totalProdukSemua += (int) $baris["jumlah_produk"];
    $totalStokSemua   += (int) $baris["total_stok"];
    $totalNilaiSemua  += (int) $baris["total_nilai_stok"];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Stok - <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="ringkasan.php" class="aktif">Ringkasan</a>
        <a href="pesan.php">Pesan</a>
        <a href="daftar-pesanan.php">Daftar Pesanan</a>
    </nav>
</header>
<main class="wadah">
    <h2>Ringkasan Stok per Kategori</h2>
    <p class="info">Data dihitung langsung dari database menggunakan <code>GROUP BY</code>.</p>
    <table class="tabel">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Produk</th>
                <th>Total Stok</th>
                <th>Total Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ringkasan as $r): ?>
                <tr>
                    <td><?= e($r["kategori"]) ?></td>
                    <td><?= (int) $r["jumlah_produk"] ?></td>
                    <td><?= (int) $r["total_stok"] ?></td>
                    <td><?= formatRupiah((int) $r["total_nilai_stok"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="font-weight: 700; background-color: #f8fafc;">
                <td>Total Keseluruhan</td>
                <td><?= $totalProdukSemua ?></td>
                <td><?= $totalStokSemua ?></td>
                <td><?= formatRupiah($totalNilaiSemua) ?></td>
            </tr>
        </tfoot>
    </table>
</main>
<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
</footer>
</body>
</html>
