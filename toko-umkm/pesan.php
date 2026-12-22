<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

$daftarProduk = ambilProduk($pdo);

$produkTerpilih = (string) filter_input(INPUT_GET, "produk");
$input = [
    "nama"        => "",
    "whatsapp"    => "",
    "kode_produk" => $produkTerpilih,
    "jumlah"      => "1",
    "catatan"     => "",
];
$kesalahan = [];
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = [
        "nama"        => trim((string) filter_input(INPUT_POST, "nama")),
        "whatsapp"    => trim((string) filter_input(INPUT_POST, "whatsapp")),
        "kode_produk" => trim((string) filter_input(INPUT_POST, "kode_produk")),
        "jumlah"      => trim((string) filter_input(INPUT_POST, "jumlah")),
        "catatan"     => trim((string) filter_input(INPUT_POST, "catatan")),
    ];

    $produk = ambilProdukByKode($pdo, $input["kode_produk"]);
    $kesalahan = validasiPesanan($input, $produk);

    if (count($kesalahan) === 0 && $produk !== null) {
        $jumlah = (int) $input["jumlah"];
        $pesanan = [
            "kode"         => "PSN-" . str_pad((string) (count(bacaPesanan()) + 1), 4, "0", STR_PAD_LEFT),
            "waktu"        => date("Y-m-d H:i:s"),
            "nama"         => $input["nama"],
            "whatsapp"     => $input["whatsapp"],
            "kode_produk"  => $produk["kode"],
            "nama_produk"  => $produk["nama"],
            "jumlah"       => $jumlah,
            "harga_satuan" => (int) $produk["harga"],
            "total"        => $jumlah * (int) $produk["harga"],
            "catatan"      => $input["catatan"],
        ];
        simpanPesanan($pesanan);
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Produk - <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="ringkasan.php">Ringkasan</a>
        <a href="pesan.php" class="aktif">Pesan</a>
        <a href="daftar-pesanan.php">Daftar Pesanan</a>
    </nav>
</header>
<main class="wadah sempit">
    <h2>Form Pemesanan</h2>
    <?php if ($sukses): ?>
        <div class="kartu" style="border-color: #16a34a; background: #f0fdf4; margin-bottom: 16px;">
            <p><strong>Pesanan berhasil disimpan!</strong> Terima kasih, <?= e($input["nama"]) ?>.</p>
            <p><a class="tombol" href="daftar-pesanan.php">Lihat Daftar Pesanan</a></p>
        </div>
    <?php endif; ?>

    <form action="pesan.php" method="post" class="kartu">
        <div class="grup-form">
            <label for="nama">Nama Pemesan</label>
            <input type="text" id="nama" name="nama" value="<?= e($input["nama"]) ?>">
            <?php if (isset($kesalahan["nama"])): ?>
                <p class="error"><?= e($kesalahan["nama"]) ?></p>
            <?php endif; ?>
        </div>

        <div class="grup-form">
            <label for="whatsapp">Nomor WhatsApp</label>
            <input type="text" id="whatsapp" name="whatsapp" value="<?= e($input["whatsapp"]) ?>" placeholder="081234567890">
            <?php if (isset($kesalahan["whatsapp"])): ?>
                <p class="error"><?= e($kesalahan["whatsapp"]) ?></p>
            <?php endif; ?>
        </div>

        <div class="grup-form">
            <label for="kode_produk">Pilih Produk</label>
            <select id="kode_produk" name="kode_produk">
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($daftarProduk as $p): ?>
                    <option value="<?= e($p["kode"]) ?>" <?= $p["kode"] === $input["kode_produk"] ? "selected" : "" ?>>
                        <?= e($p["nama"]) ?> (<?= formatRupiah((int) $p["harga"]) ?> - Stok: <?= (int) $p["stok"] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($kesalahan["kode_produk"])): ?>
                <p class="error"><?= e($kesalahan["kode_produk"]) ?></p>
            <?php endif; ?>
        </div>

        <div class="grup-form">
            <label for="jumlah">Jumlah (1-20)</label>
            <input type="number" id="jumlah" name="jumlah" min="1" max="20" value="<?= e($input["jumlah"]) ?>">
            <?php if (isset($kesalahan["jumlah"])): ?>
                <p class="error"><?= e($kesalahan["jumlah"]) ?></p>
            <?php endif; ?>
        </div>

        <div class="grup-form">
            <label for="catatan">Catatan (opsional)</label>
            <textarea id="catatan" name="catatan" rows="3"><?= e($input["catatan"]) ?></textarea>
            <?php if (isset($kesalahan["catatan"])): ?>
                <p class="error"><?= e($kesalahan["catatan"]) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="tombol">Kirim Pesanan</button>
    </form>
</main>
<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
</footer>
</body>
</html>
