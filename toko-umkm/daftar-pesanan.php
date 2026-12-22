<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/functions.php";

$daftarPesanan = array_reverse(bacaPesanan());
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="ringkasan.php">Ringkasan</a>
        <a href="pesan.php">Pesan</a>
        <a href="daftar-pesanan.php" class="aktif">Daftar Pesanan</a>
    </nav>
</header>
<main class="wadah">
    <h2>Daftar Pesanan (JSON - hingga P11)</h2>
    <?php if (count($daftarPesanan) === 0): ?>
        <p class="kosong">Belum ada pesanan yang masuk.</p>
    <?php else: ?>
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Waktu</th>
                    <th>Pemesan</th>
                    <th>WhatsApp</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarPesanan as $ps): ?>
                    <tr>
                        <td><?= e($ps["kode"]) ?></td>
                        <td><?= e($ps["waktu"]) ?></td>
                        <td><?= e($ps["nama"]) ?></td>
                        <td><?= e($ps["whatsapp"]) ?></td>
                        <td><?= e($ps["nama_produk"]) ?></td>
                        <td><?= (int) $ps["jumlah"] ?></td>
                        <td><?= formatRupiah((int) $ps["total"]) ?></td>
                        <td><?= e($ps["catatan"] ?: "-") ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
</footer>
</body>
</html>
