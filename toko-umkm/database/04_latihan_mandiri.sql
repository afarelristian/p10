-- 04_latihan_mandiri.sql - Pertemuan 10 (Latihan Mandiri no. 1)
-- Jalankan SETELAH 01_struktur.sql dan 02_data_awal.sql

USE toko_umkm;

-- Menambahkan kolom berat_gram ke tabel produk
ALTER TABLE produk ADD berat_gram INT UNSIGNED NULL AFTER stok;

-- Mengisi nilai berat_gram untuk beberapa produk
UPDATE produk SET berat_gram = 250 WHERE kode = 'P01'; -- Keripik Tempe Original
UPDATE produk SET berat_gram = 300 WHERE kode = 'P02'; -- Sambal Bawang Pedas (botol kaca)
UPDATE produk SET berat_gram = 200 WHERE kode = 'P03'; -- Kopi Robusta Lereng Lawu
UPDATE produk SET berat_gram = 400 WHERE kode = 'P04'; -- Batik Tulis Parang
UPDATE produk SET berat_gram = 150 WHERE kode = 'P05'; -- Wedang Uwuh Instan
UPDATE produk SET berat_gram = 500 WHERE kode = 'P06'; -- Serabi <Notosuman>
