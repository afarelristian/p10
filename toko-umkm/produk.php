<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

$kode = (string) filter_input(INPUT_GET, "kode");
$produk = ambilProdukByKode($pdo, $kode);
$produkLain = [];

if ($produk === null) {
    http_response_code(404);
} else {
    $produkLain = ambilProdukLain($pdo, (int) $produk["id_kategori"], (int) $produk["id"], 3);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? e($produk["nama"]) : "Produk tidak ditemukan" ?> - <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="ringkasan.php">Ringkasan</a>
        <a href="pesan.php">Pesan</a>
        <a href="daftar-pesanan.php">Daftar Pesanan</a>
    </nav>
</header>
<main class="wadah sempit">
    <?php if ($produk === null): ?>
        <h2>Produk tidak ditemukan</h2>
        <p class="kosong">Kode produk "<?= e($kode) ?>" tidak ada di katalog.</p>
        <a class="tombol" href="index.php">Kembali ke katalog</a>
    <?php else: ?>
        <?php $status = statusStok((int) $produk["stok"]); ?>
        <article class="kartu detail">
            <span class="<?= kelasBadge($status) ?>"><?= $status ?></span>
            <h2><?= e($produk["nama"]) ?></h2>
            <p class="kategori"><?= e($produk["kategori"]) ?> &middot; <?= e($produk["kode"]) ?></p>
            <p class="harga"><?= formatRupiah((int) $produk["harga"]) ?></p>
            <p><?= nl2br(e($produk["deskripsi"] ?? "")) ?></p>
            <p class="info">
                Stok tersedia: <?= (int) $produk["stok"] ?>
                <?php if ($produk["berat_gram"] !== null): ?>
                    &middot; Berat: <?= (int) $produk["berat_gram"] ?> gram
                <?php endif; ?>
            </p>
            <?php if ($produk["stok"] > 0): ?>
                <a class="tombol" href="pesan.php?produk=<?= urlencode($produk["kode"]) ?>">Pesan Sekarang</a>
            <?php endif; ?>
            <a href="index.php">Kembali ke katalog</a>
        </article>

        <?php if (count($produkLain) > 0): ?>
            <section style="margin-top: 28px;">
                <h3 style="margin-bottom: 12px;">Produk lain di kategori <?= e($produk["kategori"]) ?></h3>
                <div class="grid">
                    <?php foreach ($produkLain as $lain): ?>
                        <?php $statusLain = statusStok((int) $lain["stok"]); ?>
                        <article class="kartu">
                            <span class="<?= kelasBadge($statusLain) ?>"><?= $statusLain ?></span>
                            <h2>
                                <a href="produk.php?kode=<?= urlencode($lain["kode"]) ?>">
                                    <?= e($lain["nama"]) ?>
                                </a>
                            </h2>
                            <p class="kategori"><?= e($lain["kode"]) ?></p>
                            <p class="harga"><?= formatRupiah((int) $lain["harga"]) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>
<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
</footer>
</body>
</html>
