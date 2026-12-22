-- 03_latihan_dml.sql - Pertemuan 10 (Latihan DML)
USE toko_umkm;

SELECT * FROM produk;
SELECT kode, nama, harga FROM produk ORDER BY harga DESC;
SELECT kode, nama, stok FROM produk WHERE stok <= 10;
SELECT kode, nama FROM produk WHERE nama LIKE '%kopi%';

SELECT p.kode, p.nama, k.nama AS kategori, p.harga
FROM produk AS p
JOIN kategori AS k ON k.id = p.id_kategori
ORDER BY k.nama, p.nama;

SELECT k.nama AS kategori, COUNT(p.id) AS jumlah_produk, SUM(p.stok) AS total_stok
FROM kategori AS k
LEFT JOIN produk AS p ON p.id_kategori = k.id
GROUP BY k.id, k.nama;

SELECT ps.kode, ps.nama AS pemesan, pr.nama AS produk, ps.jumlah,
       ps.harga_satuan, ps.jumlah * ps.harga_satuan AS total
FROM pesanan AS ps
JOIN produk AS pr ON pr.id = ps.id_produk
ORDER BY ps.waktu DESC;

UPDATE produk SET stok = 20 WHERE kode = 'P02';
INSERT INTO kategori (nama) VALUES ('Kerajinan');
DELETE FROM kategori WHERE nama = 'Kerajinan';
-- DELETE FROM kategori WHERE nama = 'Makanan';
UPDATE produk SET stok = 0 WHERE kode = 'P02';
