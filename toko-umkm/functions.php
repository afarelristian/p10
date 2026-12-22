<?php
declare(strict_types=1);

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function formatRupiah(int $angka): string
{
    return "Rp" . number_format($angka, 0, ",", ".");
}

function statusStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }
    if ($stok <= 10) {
        return "Menipis";
    }
    return "Tersedia";
}

function kelasBadge(string $status): string
{
    return match ($status) {
        "Habis"   => "badge badge-habis",
        "Menipis" => "badge badge-menipis",
        default   => "badge badge-tersedia",
    };
}

function ambilSemuaKategori(PDO $pdo): array
{
    $sql = "SELECT id, nama FROM kategori ORDER BY nama";
    return $pdo->query($sql)->fetchAll();
}

// Latihan Mandiri 3: Pengurutan dengan daftar putih (whitelist)
function ambilProduk(
    PDO $pdo,
    string $kataKunci = "",
    string $kategori = "Semua",
    string $urut = "nama"
): array {
    $daftarUrut = [
        "nama"     => "p.nama ASC",
        "termurah" => "p.harga ASC",
        "termahal" => "p.harga DESC",
    ];
    $orderBy = $daftarUrut[$urut] ?? $daftarUrut["nama"];

    $sql = "SELECT p.kode, p.nama, p.harga, p.stok, k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori";
    $kondisi = [];
    $parameter = [];

    if ($kataKunci !== "") {
        $kondisi[] = "p.nama LIKE :cari";
        $parameter["cari"] = "%" . $kataKunci . "%";
    }
    if ($kategori !== "Semua") {
        $kondisi[] = "k.nama = :kategori";
        $parameter["kategori"] = $kategori;
    }
    if (count($kondisi) > 0) {
        $sql .= " WHERE " . implode(" AND ", $kondisi);
    }
    $sql .= " ORDER BY " . $orderBy;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    return $stmt->fetchAll();
}

// Latihan Mandiri 1: ikut membaca p.berat_gram
function ambilProdukByKode(PDO $pdo, string $kode): ?array
{
    $sql = "SELECT p.id, p.kode, p.nama, p.harga, p.stok, p.berat_gram, p.deskripsi,
                   p.id_kategori, k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori
            WHERE p.kode = :kode";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["kode" => $kode]);
    $produk = $stmt->fetch();
    return $produk === false ? null : $produk;
}

// Latihan Mandiri 4: Produk lain di kategori yang sama (maksimal 3, kecuali produk sendiri)
function ambilProdukLain(PDO $pdo, int $idKategori, int $idProdukKecuali, int $limit = 3): array
{
    $sql = "SELECT p.kode, p.nama, p.harga, p.stok, k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori
            WHERE p.id_kategori = :id_kategori AND p.id != :id_kecuali
            ORDER BY p.nama ASC
            LIMIT :batas";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":id_kategori", $idKategori, PDO::PARAM_INT);
    $stmt->bindValue(":id_kecuali", $idProdukKecuali, PDO::PARAM_INT);
    $stmt->bindValue(":batas", $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Latihan Mandiri 2: Ringkasan jumlah produk dan total nilai stok per kategori
function ambilRingkasanKategori(PDO $pdo): array
{
    $sql = "SELECT k.nama AS kategori,
                   COUNT(p.id) AS jumlah_produk,
                   COALESCE(SUM(p.stok), 0) AS total_stok,
                   COALESCE(SUM(p.harga * p.stok), 0) AS total_nilai_stok
            FROM kategori AS k
            LEFT JOIN produk AS p ON p.id_kategori = k.id
            GROUP BY k.id, k.nama
            ORDER BY k.nama ASC";
    return $pdo->query($sql)->fetchAll();
}

function validasiPesanan(array $input, ?array $produk): array
{
    $kesalahan = [];

    if (trim($input["nama"] ?? "") === "") {
        $kesalahan["nama"] = "Nama pemesan wajib diisi.";
    }
    if (!preg_match('/^[0-9]{10,15}$/', trim($input["whatsapp"] ?? ""))) {
        $kesalahan["whatsapp"] = "Nomor WhatsApp harus 10-15 digit angka.";
    }

    if ($produk === null) {
        $kesalahan["kode_produk"] = "Pilih produk dari daftar.";
    } elseif ($produk["stok"] === 0) {
        $kesalahan["kode_produk"] = "Maaf, stok produk ini habis.";
    }

    $jumlah = filter_var($input["jumlah"] ?? "", FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 20],
    ]);
    if ($jumlah === false) {
        $kesalahan["jumlah"] = "Jumlah harus angka 1-20.";
    } elseif ($produk !== null && $produk["stok"] > 0 && $jumlah > $produk["stok"]) {
        $kesalahan["jumlah"] = "Jumlah melebihi stok (tersisa {$produk['stok']}).";
    }

    if (mb_strlen($input["catatan"] ?? "") > 200) {
        $kesalahan["catatan"] = "Catatan maksimal 200 karakter.";
    }

    return $kesalahan;
}

function bacaPesanan(): array
{
    if (!file_exists(FILE_PESANAN)) {
        return [];
    }
    $isi = file_get_contents(FILE_PESANAN);
    $data = json_decode((string) $isi, true);
    return is_array($data) ? $data : [];
}

function simpanPesanan(array $pesanan): void
{
    $folder = dirname(FILE_PESANAN);
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
    $semua = bacaPesanan();
    $semua[] = $pesanan;
    file_put_contents(FILE_PESANAN, json_encode($semua, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
